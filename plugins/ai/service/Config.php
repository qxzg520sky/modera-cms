<?php
declare(strict_types=1);

namespace plugins\ai\service;

use think\facade\Db;

/**
 * 插件配置：统一从 tp_plugin.config 读取，缺省值来自 plugin.json 的默认值。
 * 模型密钥只保存在服务端数据库，不会输出到前台页面或前端 JS。
 */
class Config
{
    public const NAME = 'ai';

    public static function defaults(): array
    {
        return [
            'provider'      => 'ollama',
            'base_url'      => 'http://127.0.0.1:11434',
            'api_path'      => '',
            'model'         => 'qwen2.5-coder:3b',
            'api_key'       => '',
            'timeout'       => '120',
            'temperature'   => '0.7',
            'max_tokens'    => '2048',
            'system_prompt' => '你是甘肃智敏企业的内容助手。回答要准确、具体、克制，优先使用提供的本站资料；资料没有的内容不要编造。',
            'kb_enabled'    => '1',
            'kb_limit'      => '5',
            'kb_write'      => '0',
            'kb_categories' => '',
            'front_enabled' => '1',
            'rate_limit'    => '15',
            'log_enabled'   => '1',
            'schedule_token'=> '',
            'schedule_auto' => '1',
        ];
    }

    public static function all(): array
    {
        $saved = [];
        try {
            $row = Db::name('plugin')->where('name', self::NAME)->find();
            if ($row && !empty($row['config'])) {
                $saved = json_decode((string) $row['config'], true) ?: [];
            }
        } catch (\Throwable $e) {
            $saved = [];
        }

        $cfg = array_merge(self::defaults(), is_array($saved) ? $saved : []);
        return self::normalize($cfg);
    }

    /**
     * 保存设置。api_key 留空表示保持原值，传 __clear_key=1 才清空。
     * 只接受已知字段，避免把任意 POST 写进配置。
     */
    public static function save(array $input): array
    {
        $old = self::all();
        $new = $old;

        foreach (self::defaults() as $key => $default) {
            if (!array_key_exists($key, $input)) {
                continue;
            }
            $new[$key] = is_scalar($input[$key]) ? (string) $input[$key] : '';
        }

        if (trim((string) ($input['api_key'] ?? '')) === '') {
            $new['api_key'] = (string) ($old['api_key'] ?? '');
        }
        if ((string) ($input['__clear_key'] ?? '') === '1') {
            $new['api_key'] = '';
        }

        $new = self::normalize($new);
        $row = Db::name('plugin')->where('name', self::NAME)->find();
        if (!$row) {
            Db::name('plugin')->insert([
                'name'        => self::NAME,
                'title'       => 'AI 写作与知识库',
                'version'     => '1.2.0',
                'author'      => 'Modera',
                'description' => '后台接入 Ollama 或 OpenAI 兼容模型，支持单篇写作、单文档批量拆分多篇文章（草稿/发布/定时发布）与站内知识库检索；前台仅提供面向访客的问答。',
                'enabled'     => 0,
                'config'      => json_encode($new, JSON_UNESCAPED_UNICODE),
            ]);
        } else {
            Db::name('plugin')->where('name', self::NAME)->update([
                'config' => json_encode($new, JSON_UNESCAPED_UNICODE),
            ]);
        }

        return $new;
    }

    public static function normalize(array $cfg): array
    {
        $cfg['provider'] = strtolower(trim((string) ($cfg['provider'] ?? 'ollama')));
        if (!in_array($cfg['provider'], ['ollama', 'openai'], true)) {
            $cfg['provider'] = 'ollama';
        }
        $cfg['base_url'] = rtrim(trim((string) ($cfg['base_url'] ?? '')), '/');
        if ($cfg['base_url'] === '') {
            $cfg['base_url'] = $cfg['provider'] === 'ollama' ? 'http://127.0.0.1:11434' : 'https://api.openai.com/v1';
        }
        $cfg['api_path'] = trim((string) ($cfg['api_path'] ?? ''));
        if ($cfg['api_path'] !== '' && $cfg['api_path'][0] !== '/') {
            $cfg['api_path'] = '/' . $cfg['api_path'];
        }
        $cfg['model'] = trim((string) ($cfg['model'] ?? ''));
        if ($cfg['model'] === '') {
            $cfg['model'] = $cfg['provider'] === 'ollama' ? 'qwen2.5-coder:3b' : 'gpt-4o-mini';
        }
        $cfg['api_key'] = trim((string) ($cfg['api_key'] ?? ''));
        $cfg['timeout'] = (string) max(5, min(600, (int) ($cfg['timeout'] ?? 120)));
        $cfg['temperature'] = (string) max(0, min(2, (float) ($cfg['temperature'] ?? 0.7)));
        $cfg['max_tokens'] = (string) max(128, min(8192, (int) ($cfg['max_tokens'] ?? 2048)));
        $cfg['kb_limit'] = (string) max(1, min(12, (int) ($cfg['kb_limit'] ?? 5)));
        $cfg['rate_limit'] = (string) max(0, min(200, (int) ($cfg['rate_limit'] ?? 15)));
        foreach (['kb_enabled', 'kb_write', 'front_enabled', 'log_enabled', 'schedule_auto'] as $flag) {
            $cfg[$flag] = ((string) ($cfg[$flag] ?? '1')) === '0' ? '0' : '1';
        }
        $cfg['schedule_token'] = trim((string) ($cfg['schedule_token'] ?? ''));
        $cfg['system_prompt'] = trim((string) ($cfg['system_prompt'] ?? ''));
        $cfg['kb_categories'] = trim((string) ($cfg['kb_categories'] ?? ''));
        return $cfg;
    }

    public static function bool(string $key, bool $default = true): bool
    {
        $cfg = self::all();
        return ((string) ($cfg[$key] ?? ($default ? '1' : '0'))) !== '0';
    }

    /** 实际请求的完整地址 */
    public static function endpoint(): string
    {
        $cfg  = self::all();
        $base = $cfg['base_url'];
        $path = $cfg['api_path'];

        if ($path !== '') {
            return $base . $path;
        }
        if ($cfg['provider'] === 'ollama') {
            return $base . '/api/chat';
        }
        if (str_ends_with($base, '/chat/completions')) {
            return $base;
        }
        if (str_ends_with($base, '/v1')) {
            return $base . '/chat/completions';
        }
        return $base . '/v1/chat/completions';
    }

    /** 给后台展示的脱敏配置 */
    public static function forAdmin(): array
    {
        $cfg = self::all();
        $key = (string) $cfg['api_key'];
        $cfg['api_key_hint'] = $key === '' ? '' : '已保存，尾号 ' . substr($key, -4);
        $cfg['api_key'] = '';
        return $cfg;
    }

    /** 知识库栏目过滤：逗号分隔栏目 id，空表示全部 */
    public static function kbCategoryIds(): array
    {
        $raw = (string) (self::all()['kb_categories'] ?? '');
        if ($raw === '') {
            return [];
        }
        $ids = [];
        foreach (preg_split('/[,，\s]+/u', $raw) ?: [] as $v) {
            if (ctype_digit($v)) {
                $ids[] = (int) $v;
            }
        }
        return array_values(array_unique($ids));
    }
}
