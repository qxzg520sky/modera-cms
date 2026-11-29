<?php
declare(strict_types=1);

namespace plugins\ai\service;

/**
 * 统一模型客户端：
 * - Ollama 原生 /api/chat
 * - 任意 OpenAI 兼容 /v1/chat/completions（DeepSeek、通义、智谱、Moonshot、OpenAI 等）
 *
 * 只在服务端读取 API Key，不把密钥下发到浏览器。
 */
class Llm
{
    /**
     * @param array $messages [['role'=>'system|user|assistant','content'=>'...']]
     * @param array $options  model/temperature/max_tokens/timeout/kind
     * @return array{ok:bool,content:string,error:string,model:string,http:int,latency:float,endpoint:string}
     */
    public static function chat(array $messages, array $options = []): array
    {
        $cfg = Config::all();
        $model = trim((string) ($options['model'] ?? '')) ?: $cfg['model'];
        $temperature = isset($options['temperature']) ? (float) $options['temperature'] : (float) $cfg['temperature'];
        $maxTokens = isset($options['max_tokens']) ? (int) $options['max_tokens'] : (int) $cfg['max_tokens'];
        $timeout = isset($options['timeout']) ? (int) $options['timeout'] : (int) $cfg['timeout'];
        $kind = (string) ($options['kind'] ?? 'chat');
        $endpoint = Config::endpoint();

        $body = [
            'model'    => $model,
            'messages' => $messages,
            'stream'   => false,
        ];
        if ($cfg['provider'] === 'ollama') {
            $body['options'] = [
                'temperature' => max(0, min(2, $temperature)),
                'num_predict' => max(128, min(8192, $maxTokens)),
            ];
        } else {
            $body['temperature'] = max(0, min(2, $temperature));
            $body['max_tokens'] = max(128, min(8192, $maxTokens));
        }

        $payload = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($payload === false) {
            return self::result(false, '', '请求参数序列化失败', $model, 0, 0.0, $endpoint);
        }

        $headers = ['Content-Type: application/json; charset=utf-8', 'Accept: application/json'];
        if ((string) $cfg['api_key'] !== '') {
            $headers[] = 'Authorization: Bearer ' . $cfg['api_key'];
        }

        $ch = curl_init($endpoint);
        if ($ch === false) {
            return self::result(false, '', 'cURL 初始化失败', $model, 0, 0.0, $endpoint);
        }

        $caFile = root_path() . 'app/service/cacert.pem';
        $opts = [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => false,
            CURLOPT_TIMEOUT        => max(5, $timeout),
            CURLOPT_CONNECTTIMEOUT => min(15, max(3, $timeout)),
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ];
        if (is_file($caFile)) {
            $opts[CURLOPT_CAINFO] = $caFile;
        } elseif (stripos($endpoint, 'https://') === 0) {
            // Windows 本地 PHP 常缺 CA 证书；若站点未提供 cacert.pem，则退化为不校验证书，
            // 仅用于内网/自建网关。生产环境建议补齐 app/service/cacert.pem。
            $opts[CURLOPT_SSL_VERIFYPEER] = false;
            $opts[CURLOPT_SSL_VERIFYHOST] = 0;
        }
        curl_setopt_array($ch, $opts);

        $start = microtime(true);
        $raw = curl_exec($ch);
        $latency = round(microtime(true) - $start, 3);
        $errno = curl_errno($ch);
        $curlError = curl_error($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errno !== 0 || $raw === false) {
            self::log($kind, $model, $messages, (string) $raw, 'fail', $curlError, $options);
            return self::result(false, '', '模型请求失败：' . ($curlError ?: '网络错误'), $model, $http, $latency, $endpoint);
        }

        $decoded = json_decode((string) $raw, true);
        if ($http >= 400) {
            $msg = self::errorMessage($decoded, (string) $raw);
            self::log($kind, $model, $messages, (string) $raw, 'fail', $msg, $options);
            return self::result(false, '', '模型返回 HTTP ' . $http . '：' . $msg, $model, $http, $latency, $endpoint);
        }
        if (!is_array($decoded)) {
            $msg = '模型返回内容不是合法 JSON';
            self::log($kind, $model, $messages, (string) $raw, 'fail', $msg, $options);
            return self::result(false, '', $msg, $model, $http, $latency, $endpoint);
        }

        $content = '';
        if ($cfg['provider'] === 'ollama') {
            $content = (string) ($decoded['message']['content'] ?? '');
            if ($content === '' && isset($decoded['response'])) {
                $content = (string) $decoded['response'];
            }
        } else {
            $content = (string) ($decoded['choices'][0]['message']['content'] ?? '');
            if ($content === '' && isset($decoded['choices'][0]['text'])) {
                $content = (string) $decoded['choices'][0]['text'];
            }
        }
        $content = trim($content);
        if ($content === '') {
            $msg = '模型返回空内容';
            self::log($kind, $model, $messages, (string) $raw, 'fail', $msg, $options);
            return self::result(false, '', $msg, $model, $http, $latency, $endpoint);
        }

        self::log($kind, $model, $messages, $content, 'ok', '', $options);
        return self::result(true, $content, '', $model, $http, $latency, $endpoint);
    }

    /** 测试连接：真正走一次很短的对话，避免只测 /tags 误判 */
    public static function test(): array
    {
        $ret = self::chat([
            ['role' => 'system', 'content' => '你只做连通性测试，回答必须简短。'],
            ['role' => 'user', 'content' => '请只回复四个字：连接成功'],
        ], ['kind' => 'test', 'temperature' => 0.1, 'max_tokens' => 128]);
        return $ret;
    }

    private static function result(bool $ok, string $content, string $error, string $model, int $http, float $latency, string $endpoint): array
    {
        return [
            'ok'       => $ok,
            'content'  => $content,
            'error'    => $error,
            'model'    => $model,
            'http'     => $http,
            'latency'  => $latency,
            'endpoint' => $endpoint,
        ];
    }

    private static function errorMessage($decoded, string $raw): string
    {
        if (is_array($decoded)) {
            $msg = $decoded['error']['message'] ?? $decoded['error'] ?? $decoded['message'] ?? '';
            if (is_array($msg)) {
                $msg = json_encode($msg, JSON_UNESCAPED_UNICODE);
            }
            if (trim((string) $msg) !== '') {
                return mb_substr(trim((string) $msg), 0, 300);
            }
        }
        return mb_substr(trim(strip_tags($raw)), 0, 300);
    }

    private static function log(string $kind, string $model, array $messages, string $response, string $status, string $error, array $options): void
    {
        $prompt = '';
        foreach ($messages as $m) {
            $prompt .= '[' . ($m['role'] ?? 'user') . '] ' . ($m['content'] ?? '') . "\n";
        }
        Logger::write(
            $kind,
            $model,
            $prompt,
            $response,
            $status,
            $error,
            (string) ($options['ip'] ?? ''),
            (int) ($options['admin_id'] ?? 0)
        );
    }
}
