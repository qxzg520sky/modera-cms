<?php
// 应用公共文件

if (!function_exists('e')) {
    /** HTML 转义输出 */
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('setting')) {
    /** 读取系统设置 */
    function setting(string $name, $default = null)
    {
        return \app\model\Setting::getValue($name, $default);
    }
}

if (!function_exists('rss_footer_link')) {
    /**
     * 页脚 RSS 小链接。模板在 </footer> 前调用：
     * <?= rss_footer_link() ?>
     * 以后新开发模板也按这一行加，系统级兜底仍会覆盖没加的主题。
     */
    function rss_footer_link(): string
    {
        return \app\service\RssService::footerLink();
    }
}

if (!function_exists('theme_setting')) {
    /**
     * 读取当前模板的自定义设置。
     * 模板在 theme.json 的 config 数组里声明字段，后台保存后这里按字段名读取。
     */
    function theme_setting(string $key, $default = null)
    {
        $theme = \app\service\ThemeManager::current();
        static $cache = [];
        if (!array_key_exists($theme, $cache)) {
            $raw = (string) \app\model\Setting::getValue('theme_config_' . $theme, '');
            $vals = $raw !== '' ? (json_decode($raw, true) ?: []) : [];
            $metaFile = root_path() . 'themes/' . $theme . '/theme.json';
            $meta = is_file($metaFile) ? (json_decode((string) file_get_contents($metaFile), true) ?: []) : [];
            foreach ((array) ($meta['config'] ?? []) as $field) {
                $name = (string) ($field['name'] ?? '');
                if ($name !== '' && !array_key_exists($name, $vals)) {
                    $vals[$name] = $field['default'] ?? '';
                }
            }
            $cache[$theme] = $vals;
        }
        $val = $cache[$theme][$key] ?? null;
        // 后台没有填（或清空）时回退到模板自带的默认值，避免模板写死内容被空串吞掉
        if ($val === null || $val === '') {
            return $default;
        }
        return $val;
    }
}

if (!function_exists('theme_text_override')) {
    /**
     * 模板演示文案覆盖表。
     * 后台「模板设置 → 演示文案覆盖」每行一条：原文 | 新文案 | English 文案
     * 第二、三列留空表示沿用模板自带文案，英文列留空时英文站仍用模板里的英文。
     */
    function theme_text_override(): array
    {
        static $map = null;
        if ($map !== null) {
            return $map;
        }
        $map = [];
        $raw = (string) theme_setting('text_override', '');
        if (trim($raw) === '') {
            return $map;
        }
        foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
            $line = trim((string) $line);
            if ($line === '') {
                continue;
            }
            $p = array_map('trim', explode('|', $line));
            $key = (string) ($p[0] ?? '');
            if ($key === '') {
                continue;
            }
            $map[$key] = [(string) ($p[1] ?? ''), (string) ($p[2] ?? '')];
        }
        return $map;
    }
}

if (!function_exists('theme_text')) {
    /**
     * 演示文案查覆盖表：命中返回替换后的文案，未命中返回 null（模板继续用自带的双语逻辑）。
     */
    function theme_text(string $zh, string $en = ''): ?string
    {
        $map = theme_text_override();
        if (!isset($map[$zh])) {
            return null;
        }
        [$ovZh, $ovEn] = $map[$zh];
        $isEn = false;
        try {
            $isEn = function_exists('current_lang') && current_lang() === 'en';
        } catch (\Throwable $e) {
        }
        if ($isEn) {
            if ($ovEn !== '') {
                return $ovEn;
            }
            return $en !== '' ? $en : null;
        }
        return $ovZh !== '' ? $ovZh : null;
    }
}

if (!function_exists('theme_rows')) {
    /**
     * 把后台「多行文本」设置解析成模板里原来那套演示数组。
     *
     * 模板用法（原来写死的数组保留，紧接着加一行即可）：
     *   $services = [ ['name' => '品牌策略', 'desc' => '…'], … ];
     *   $services = theme_rows('services', $services, ['name', 'desc']);
     *
     * 约定：
     *   - 每行一条，字段用英文竖线 | 分隔，顺序与 $cols 一致；
     *   - 行数由文本行数决定；图片、图标、链接等没写进 $cols 的键，沿用同序号默认项，
     *     超出默认条数时沿用第一条，保证模板里的 img/icon 始终有值；
     *   - 没设置或清空时原样返回 $defaults，模板行为与改动前一致。
     */
    function theme_rows(string $key, array $defaults, array $cols): array
    {
        $raw = theme_setting($key, '');
        if (!is_string($raw) || trim($raw) === '') {
            return $defaults;
        }
        $cols = array_values($cols);
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($raw)) as $line) {
            $line = trim((string) $line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $base  = $defaults[count($rows)] ?? ($defaults[0] ?? []);
            if (!is_array($base)) {
                $base = [];
            }
            $row = $base;
            foreach ($cols as $ci => $col) {
                $row[$col] = $parts[$ci] ?? '';
            }
            $rows[] = $row;
        }
        return $rows ?: $defaults;
    }
}

if (!function_exists('theme_rows_text')) {
    /**
     * 把演示数组转成「多行文本」，用于 theme.json 里 textarea 的默认值。
     * 与 theme_rows() 互为一对：后台看到的就是这一份可编辑文本。
     */
    function theme_rows_text(array $rows, array $cols): string
    {
        $lines = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $cells = [];
            foreach (array_values($cols) as $col) {
                $cells[] = str_replace(['|', "\r", "\n"], ['/', ' ', ' '], (string) ($row[$col] ?? ''));
            }
            $lines[] = implode(' | ', $cells);
        }
        return implode("\n", $lines);
    }
}

if (!function_exists('theme_config_all')) {
    /** 当前模板的全部自定义设置 */
    function theme_config_all(): array
    {
        $keys = [];
        $theme = \app\service\ThemeManager::current();
        $metaFile = root_path() . 'themes/' . $theme . '/theme.json';
        $meta = is_file($metaFile) ? (json_decode((string) file_get_contents($metaFile), true) ?: []) : [];
        foreach ((array) ($meta['config'] ?? []) as $field) {
            $name = (string) ($field['name'] ?? '');
            if ($name !== '') {
                $keys[$name] = theme_setting($name, $field['default'] ?? '');
            }
        }
        return $keys;
    }
}

if (!function_exists('asset_public_url')) {
    /** public 资源地址：兼容「项目根目录」与「public 为站点根」两种部署 */
    function asset_public_url(string $path): string
    {
        $root = rtrim(str_replace('\\', '/', (string) ($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
        $base = ($root !== '' && is_dir($root . '/public')) ? '/public' : '';
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('admin_url')) {
    function admin_url(string $path = ''): string
    {
        return '/admin' . ($path === '' ? '' : '/' . ltrim($path, '/'));
    }
}

if (!function_exists('plugin_url')) {
    function plugin_url(string $name, string $path = ''): string
    {
        return '/admin/plugin/' . $name . '/' . ltrim($path, '/');
    }
}

if (!function_exists('arr_get')) {
    function arr_get(array $arr, string $key, $default = null)
    {
        return array_key_exists($key, $arr) ? $arr[$key] : $default;
    }
}

if (!function_exists('json_ok')) {
    function json_ok($data = [], string $msg = 'ok')
    {
        return json(['code' => 0, 'msg' => $msg, 'data' => $data]);
    }
}

if (!function_exists('json_err')) {
    function json_err(string $msg, int $code = 1)
    {
        return json(['code' => $code, 'msg' => $msg, 'data' => null]);
    }
}

if (!function_exists('pager_html')) {
    /** 简易分页条 */
    function pager_html(int $page, int $total, int $size, string $baseUrl): string
    {
        $pages = (int) ceil($total / max(1, $size));
        if ($pages <= 1) {
            return '';
        }
        $sep  = strpos($baseUrl, '?') === false ? '?' : '&';
        $html = '<div class="pager">';
        for ($i = 1; $i <= $pages; $i++) {
            if ($pages > 9 && $i > 2 && $i < $pages - 1 && abs($i - $page) > 1) {
                if ($i === 3) {
                    $html .= '<span>…</span>';
                }
                continue;
            }
            if ($i === $page) {
                $html .= '<span class="cur">' . $i . '</span>';
            } else {
                $html .= '<a href="' . e($baseUrl . $sep . 'page=' . $i) . '">' . $i . '</a>';
            }
        }
        return $html . '</div>';
    }
}

if (!function_exists('is_mobile')) {
    /**
     * 是否手机端访问
     * 优先级：URL 参数 ?mobile=1|0（会记住 30 天） > cookie > User-Agent
     * 说明：手机模板放在 themes/{主题}/mobile/ 下，没有则自动回落 PC 模板
     */
    function is_mobile(): bool
    {
        static $value = null;
        if ($value !== null) {
            return $value;
        }

        $q = $_GET['mobile'] ?? null;
        if ($q === '1' || $q === '0') {
            if (!headers_sent()) {
                setcookie('site_mobile', (string) $q, time() + 86400 * 30, '/');
            }
            return $value = ($q === '1');
        }

        if (!empty($_COOKIE['site_mobile'])) {
            return $value = ($_COOKIE['site_mobile'] === '1');
        }

        $ua = strtolower((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if ($ua === '') {
            return $value = false;
        }
        // 平板也走手机模板（竖屏居多），可按需去掉 ipad
        return $value = (bool) preg_match('/(iphone|ipod|ipad|android|mobile|windows phone|blackberry|opera mini|iemobile|micromessenger)/', $ua);
    }
}

if (!function_exists('device_type')) {
    /** 当前设备：mobile / pc */
    function device_type(): string
    {
        return is_mobile() ? 'mobile' : 'pc';
    }
}

/* ===================== 多语言（由插件 plugins/multilang 提供） =====================
 * 说明：这几个函数属于“内置能力”，插件卸载后依然存在但会退化为纯中文，不会报错。
 * 语言通过 URL 前缀区分，例如 /en/ 、/en/c/product ；默认语言（zh-cn）不带前缀。
 */

if (!function_exists('multilang_config')) {
    function multilang_config(): array
    {
        static $cfg = null;
        if ($cfg !== null) {
            return $cfg;
        }

        $cfg = ['enabled' => false, 'default' => 'zh-cn', 'langs' => [], 'names' => []];

        try {
            $row = \think\facade\Db::name('plugin')->where('name', 'multilang')->find();
            if ($row && (int) $row['enabled'] === 1) {
                $c = json_decode((string) $row['config'], true) ?: [];
                $cfg['enabled'] = true;
                $cfg['default'] = strtolower((string) ($c['default_lang'] ?? 'zh-cn'));

                $names = (array) ($c['names'] ?? []);
                $rawLangs = trim((string) ($c['langs'] ?? ''));
                // 插件启用但未配置语言时默认开放英文，避免 /en 路由生效却仍输出中文 lang
                if ($rawLangs === '') {
                    $rawLangs = 'en';
                }
                foreach (preg_split('/[,\s]+/', $rawLangs) as $code) {
                    $code = strtolower(trim($code));
                    if ($code === '' || $code === $cfg['default']) {
                        continue;
                    }
                    if (!preg_match('/^[a-z]{2,3}(_[a-z]{2,4})?$/', $code)) {
                        continue;
                    }
                    $cfg['langs'][] = $code;
                    $cfg['names'][$code] = $names[$code] ?? strtoupper($code);
                }
            }
        } catch (\Throwable $e) {
            $cfg = ['enabled' => false, 'default' => 'zh-cn', 'langs' => [], 'names' => []];
        }

        return $cfg;
    }
}

if (!function_exists('current_lang')) {
    /** 当前语言代码，按 URL 前缀判断 */
    function current_lang(): string
    {
        static $lang = null;
        if ($lang !== null) {
            return $lang;
        }

        $cfg = multilang_config();
        if (!$cfg['enabled'] || !$cfg['langs']) {
            return $lang = $cfg['default'] ?: 'zh-cn';
        }

        $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = '/' . ltrim($path, '/');

        foreach ($cfg['langs'] as $code) {
            if ($path === '/' . $code || strpos($path, '/' . $code . '/') === 0) {
                return $lang = $code;
            }
        }
        return $lang = $cfg['default'];
    }
}

if (!function_exists('lang')) {
    /** 界面文案翻译：中文原文作为 key，找不到词条就原样返回 */
    function lang(string $key, ?string $fallback = null): string
    {
        $cfg  = multilang_config();
        $code = current_lang();

        if (!$cfg['enabled'] || $code === $cfg['default']) {
            return $key;
        }

        static $dict = [];
        if (!isset($dict[$code])) {
            $file        = root_path() . 'plugins/multilang/lang/' . $code . '.php';
            $dict[$code] = is_file($file) ? (array) include $file : [];
        }

        return (string) ($dict[$code][$key] ?? ($fallback ?? $key));
    }
}

if (!function_exists('ml')) {
    /** 取多语言字段：当前语言该字段有值就用，没有回落中文 */
    function ml(array $row, string $field, $default = '')
    {
        $cfg  = multilang_config();
        $code = current_lang();

        if ($cfg['enabled'] && $code !== $cfg['default']) {
            $key = $field . '_' . str_replace('-', '_', $code);
            if (isset($row[$key]) && $row[$key] !== '' && $row[$key] !== null) {
                return $row[$key];
            }
        }

        return $row[$field] ?? $default;
    }
}

if (!function_exists('permalink_prefix')) {
    /**
     * 永久链接前缀（文章 / 栏目 / 单页），系统设置里可改，默认 a、c、p。
     * 只认合法的字母数字短串；非法或重名时自动回落默认值，保证前台永远能路由。
     */
    function permalink_prefix(string $type = 'post'): string
    {
        static $prefixes = null;
        if ($prefixes !== null) {
            return $prefixes[$type] ?? $prefixes['post'];
        }

        $defaults = ['post' => 'a', 'cat' => 'c', 'page' => 'p'];
        $prefixes = [];
        $used     = [];

        foreach ($defaults as $t => $default) {
            $value = strtolower(trim((string) setting('permalink_' . $t . '_prefix', $default)));
            $value = trim($value, '/');

            if ($value === '' || !preg_match('/^[a-z0-9][a-z0-9_-]{0,29}$/', $value) || isset($used[$value])) {
                $value = $default;
            }
            // 连默认值都被占用（例如把文章前缀设成了 c），就往后找一个没用过的
            if (isset($used[$value])) {
                for ($i = 1; $i < 20; $i++) {
                    $alt = $default . $i;
                    if (!isset($used[$alt])) {
                        $value = $alt;
                        break;
                    }
                }
            }

            $prefixes[$t] = $value;
            $used[$value]  = true;
        }

        return $prefixes[$type] ?? $prefixes['post'];
    }
}

if (!function_exists('permalink_path')) {
    /**
     * 把模板/插件里写死的 /a/、/c/、/p/ 换成当前配置的前缀。
     * 所有主题、旧模板都走 lang_path()，在入口统一改写，改前缀后旧主题也不会链到 404。
     */
    function permalink_path(string $path): string
    {
        if ($path === '' || $path === '/') {
            return $path;
        }
        if (preg_match('#^(https?:)?//#i', $path)) {
            return $path;
        }

        $map = [
            'a' => permalink_prefix('post'),
            'c' => permalink_prefix('cat'),
            'p' => permalink_prefix('page'),
        ];

        foreach ($map as $old => $new) {
            if ($new === $old) {
                continue;
            }
            if (preg_match('#^/' . $old . '(?=/|$)#', $path)) {
                return '/' . $new . substr($path, strlen($old) + 1);
            }
        }

        return $path;
    }
}

if (!function_exists('lang_path')) {
    /** 给内部链接加语言前缀（默认语言不加），同时应用永久链接前缀 */
    function lang_path(string $path = '/'): string
    {
        $path = permalink_path($path);

        $cfg  = multilang_config();
        $code = current_lang();

        if (!$cfg['enabled'] || !$cfg['langs'] || $code === $cfg['default']) {
            return $path;
        }

        if ($path === '/' || $path === '') {
            return '/' . $code . '/';
        }

        if (strpos($path, 'http') === 0) {
            return $path;
        }

        return '/' . $code . '/' . ltrim($path, '/');
    }
}

if (!function_exists('lang_url')) {
    /** 当前页面在指定语言下的地址（用于语言切换） */
    function lang_url(string $code): string
    {
        $cfg     = multilang_config();
        $default = $cfg['default'] ?: 'zh-cn';

        $uri   = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $parts = explode('?', $uri, 2);
        $path  = $parts[0] === '' ? '/' : $parts[0];
        $qs    = $parts[1] ?? '';

        foreach ($cfg['langs'] as $c) {
            if ($path === '/' . $c || strpos($path, '/' . $c . '/') === 0) {
                $path = substr($path, strlen('/' . $c));
                if ($path === '' || $path === false) {
                    $path = '/';
                }
                break;
            }
        }

        if ($code !== $default) {
            $path = '/' . $code . ($path === '/' ? '/' : $path);
        }

        return $path . ($qs !== '' ? '?' . $qs : '');
    }
}

if (!function_exists('lang_switcher')) {
    /** 语言切换器 HTML，未启用多语言时返回空串 */
    function lang_switcher(string $class = 'lang-switch'): string
    {
        $cfg = multilang_config();
        if (!$cfg['enabled'] || !$cfg['langs']) {
            return '';
        }

        $cur   = current_lang();
        $items = [['code' => $cfg['default'], 'name' => '中文']];
        foreach ($cfg['langs'] as $c) {
            $items[] = ['code' => $c, 'name' => $cfg['names'][$c] ?? strtoupper($c)];
        }

        $html = '<div class="' . $class . '">';
        foreach ($items as $item) {
            $html .= '<a class="' . ($cur === $item['code'] ? 'active' : '') . '" href="'
                . e(lang_url($item['code'])) . '" hreflang="' . e($item['code']) . '">'
                . e($item['name']) . '</a>';
        }
        return $html . '</div>';
    }
}

if (!function_exists('media_picker_assets')) {
    /** 媒体选择器资源，只在后台编辑器页面按需加载一次 */
    function media_picker_assets(): string
    {
        static $done = false;
        if ($done) {
            return '';
        }
        $done = true;

        $js  = root_path() . 'public/static/admin/media-picker.js';
        $css = root_path() . 'public/static/admin/media-picker.css';
        if (!is_file($js)) {
            return '';
        }
        $v    = (string) @filemtime($js);
        $base = '/static/admin';
        $out  = '';
        if (is_file($css)) {
            $out .= '<link rel="stylesheet" href="' . e($base . '/media-picker.css?v=' . @filemtime($css)) . '">';
        }
        return $out . '<script src="' . e($base . '/media-picker.js?v=' . $v) . '"></script>';
    }
}

if (!function_exists('media_picker_button')) {
    /** 编辑器上方的“从媒体库插入”按钮，点击后由 media-picker.js 处理 */
    function media_picker_button(string $name = ''): string
    {
        return '<div class="edx-media-bar">'
            . '<button type="button" class="edx-media-open" data-media-editor="' . e($name) . '">🖼 从媒体库插入</button>'
            . '<span>本地图片、视频、音频、附件和外链，点选后插入正文</span>'
            . '</div>';
    }
}

if (!function_exists('rich_editor')) {
    /**
     * 富文本编辑器（wangEditor 5，本地文件，不依赖外网）
     * $name 表单字段名，$value 初始 HTML。页面里可多次调用，库只加载一次。
     * $opts 可选：upload=图片上传接口（默认后台），media=false 不显示「从媒体库插入」（前台会员用）
     */
    function rich_editor(string $name, string $value = '', string $height = '460px', array $opts = []): string
    {
        $uploadUrl = (string) ($opts['upload'] ?? '/admin/upload/image');
        $showMedia = ($opts['media'] ?? true) !== false;

        // 编辑器切换插件：启用后由插件决定渲染 WangEditor 或 Vditor
        try {
            $editorPlugin = \think\facade\Db::name('plugin')->where('name', 'editor')->find();
            if ($editorPlugin && (int) ($editorPlugin['enabled'] ?? 0) === 1) {
                $editorService = root_path() . 'plugins/editor/service/Editor.php';
                if (is_file($editorService)) {
                    require_once $editorService;
                    if (class_exists('plugins\\editor\\service\\Editor')) {
                        return \plugins\editor\service\Editor::render($name, $value, $height, $opts);
                    }
                }
            }
        } catch (\Throwable $e) {
            // 插件异常时回落到内置 WangEditor，保证后台可用
        }

        static $loaded = false;
        static $seq    = 0;
        $seq++;
        $id = 're' . $seq . '_' . preg_replace('/\W/', '_', $name);

        $out = '';
        if (!$loaded) {
            $loaded = true;
            $out .= '<link rel="stylesheet" href="/static/editor/wangeditor/style.css">';
            $out .= '<script src="/static/editor/wangeditor/index.js"></script>';
            $out .= media_picker_assets();
            $out .= '<style>.re-box{border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;background:#fff}'
                . '.re-toolbar{border-bottom:1px solid #e5e7eb;background:#fafbfc}'
                . '.re-body{overflow-y:auto}.re-body .w-e-text-container{background:#fff}'
                . '.re-hint{font-size:12px;color:#9aa3af;margin:6px 0 0}</style>';
        }

        $out .= ($showMedia ? media_picker_button($name) : '')
            . '<div class="re-box"><div id="' . $id . '_tb" class="re-toolbar"></div>'
            . '<div id="' . $id . '_ed" class="re-body" style="height:' . e($height) . '"></div></div>'
            . '<div class="re-hint">支持加粗、标题、列表、表格、链接，图片可直接上传或粘贴网络地址</div>'
            . '<textarea name="' . e($name) . '" id="' . $id . '_ta" style="display:none">' . e($value) . '</textarea>';

        $js = 'var E=window.wangEditor,ed=document.getElementById("' . $id . '_ed"),ta=document.getElementById("' . $id . '_ta");'
            . 'if(!E||!ed||!ta)return;'
            // 老文章常见图片/视频直接挂在正文顶层，WangEditor 的 HTML 转 Slate 会算出越界路径并整块空白。
            // 先把顶层媒体节点包进 <p>，再交给编辑器解析。
            . 'var h=ta.value||"<p><br></p>",box=document.createElement("div");box.innerHTML=h;'
            // figure/figcaption 不是 WangEditor 认识的节点，图片会被整块丢掉。先摊平成 <p><img></p> + <p><em>说明</em></p>。
            . 'Array.prototype.forEach.call(box.querySelectorAll("figure"),function(f){var frag=document.createDocumentFragment(),cap=f.querySelector("figcaption"),mt=f.querySelectorAll("img,video,audio,iframe");Array.prototype.forEach.call(mt,function(m){var p=document.createElement("p");p.appendChild(m);frag.appendChild(p);});if(cap&&cap.textContent.trim()){var cp=document.createElement("p"),em=document.createElement("em");em.textContent=cap.textContent.trim();cp.appendChild(em);frag.appendChild(cp);}f.parentNode.replaceChild(frag,f);});'
            . 'Array.prototype.slice.call(box.childNodes).forEach(function(n){if(n.nodeType===1&&/^(IMG|VIDEO|AUDIO|IFRAME)$/i.test(n.tagName)){var p=document.createElement("p");box.insertBefore(p,n);p.appendChild(n);}});h=box.innerHTML;'
            . 'var editor=E.createEditor({selector:"#' . $id . '_ed",html:h,config:{placeholder:"在这里写正文…",MENU_CONF:{uploadImage:{customUpload:function(file,insertFn){var f=new FormData();f.append("file",file);fetch(' . json_encode($uploadUrl) . ',{method:"POST",body:f,credentials:"same-origin"}).then(function(r){return r.json()}).then(function(j){if(j&&j.errno===0&&j.data&&j.data.url){insertFn(j.data.url,j.data.alt||"",j.data.href||"")}else{alert((j&&j.message)||"图片上传失败")}}).catch(function(){alert("图片上传失败，检查网络")})}}}}});'
            . 'E.createToolbar({editor:editor,selector:"#' . $id . '_tb",config:{excludeKeys:["fullScreen"]}});'
            . 'window.ModeraEditor=window.ModeraEditor||{instances:{}};'
            . 'window.ModeraEditor.instances[' . json_encode($name, JSON_UNESCAPED_UNICODE) . ']={kind:"wangeditor",get:function(){return editor.getHtml()},set:function(html){html=html||"<p><br></p>";editor.setHtml(html);ta.value=html;},insert:function(html){html=html||"";if(!html)return false;var placed=false;try{if(typeof editor.restoreSelection==="function")editor.restoreSelection();if(typeof editor.dangerouslyInsertHtml==="function"){editor.dangerouslyInsertHtml(html);placed=true}else if(typeof editor.insertNode==="function"){var box=document.createElement("div");box.innerHTML=html;Array.prototype.slice.call(box.childNodes).forEach(function(n){editor.insertNode(n)});placed=true}}catch(e){placed=false}if(!placed){var before=editor.getHtml()||"";editor.setHtml(before+html)}ta.value=editor.getHtml();return placed},insertMedia:function(item){var html=window.ModeraMediaPicker?ModeraMediaPicker.html(item):"";return html?this.insert(html):false}};'
            . 'if(ta.form){ta.form.addEventListener("submit",function(){ta.value=editor.getHtml()})}';

        return $out . '<script>(function(){' . $js . '})();</script>';
    }
}

if (!function_exists('plugin_hook')) {
    /**
     * 前台插件钩子：主题模板里写 <?= plugin_hook('front_footer') ?>
     * 遍历已启用的插件，执行 plugins/{插件名}/hook/{钩子}.php 的输出。
     * 插件停用或卸载后这里返回空字符串，前台不留任何痕迹。
     */
    function plugin_hook(string $point): string
    {
        $out = '';
        try {
            foreach (\app\service\PluginManager::enabled() as $plugin) {
                $file = root_path() . 'plugins/' . $plugin . '/hook/' . $point . '.php';
                if (!is_file($file)) {
                    continue;
                }
                ob_start();
                include $file;
                $out .= (string) ob_get_clean();
            }
        } catch (\Throwable $e) {
            $out = '';
        }
        return $out;
    }
}

if (!function_exists('plugin_filter')) {
    /**
     * 前台插件过滤钩子：主题里写 plugin_filter('home_slides', $默认数据)
     * 遍历已启用的插件，执行 plugins/{插件名}/hook/filter_{钩子}.php，
     * 钩子文件里可以直接用 $value，并 return 修改后的值；数组或字符串都可以，
     * return 空数组/空字符串则保留原值。
     * 没有插件接管时原样返回，主题不受影响。
     */
    function plugin_filter(string $point, $value)
    {
        try {
            foreach (\app\service\PluginManager::enabled() as $plugin) {
                $file = root_path() . 'plugins/' . $plugin . '/hook/filter_' . $point . '.php';
                if (!is_file($file)) {
                    continue;
                }
                $ret = include $file;
                if (is_array($ret)) {
                    if ($ret) {
                        $value = $ret;
                    }
                } elseif (is_string($ret) && $ret !== '') {
                    // 字符串过滤钩子（如整页 HTML 输出增强）
                    $value = $ret;
                }
            }
        } catch (\Throwable $e) {
        }
        return $value;
    }
}

if (!function_exists('article_comments')) {
    /**
     * 模板评论钩子：所有主题在文章正文后调用，评论区样式与逻辑由系统统一输出。
     * 主题只传当前文章行，不自己查库、不自己写表单。
     */
    function article_comments($row): string
    {
        if (!is_array($row) || empty($row['id'])) {
            return '';
        }
        return \app\service\CommentService::section((int) $row['id'], (int) ($row['allow_comment'] ?? 1), $row);
    }
}

if (!function_exists('feed_sort_tabs')) {
    /**
     * 文章列表排序条：按兴趣 / 最新 / 热门 / 关注。
     * 主题里直接 echo feed_sort_tabs() 即可，装了千人千面才出现「按兴趣」并默认选中，没装就是最新/热门。
     */
    function feed_sort_tabs(): string
    {
        try {
            return \app\service\FeedSort::tabs();
        } catch (\Throwable $e) {
            return '';
        }
    }
}

if (!function_exists('feed_sort_apply')) {
    /**
     * 按当前排序档位给文章列表排序（主题取完数据后调一次）。
     */
    function feed_sort_apply(array $rows, string $scene = 'home'): array
    {
        try {
            return \app\service\FeedSort::apply($rows, $scene);
        } catch (\Throwable $e) {
            return $rows;
        }
    }
}

if (!function_exists('feed_sort_current')) {
    /**
     * 当前排序档位：pz（按兴趣）/ new（最新）/ hot（热门）/ follow（关注）。
     */
    function feed_sort_current(): string
    {
        try {
            return \app\service\FeedSort::current();
        } catch (\Throwable $e) {
            return 'new';
        }
    }
}

if (!function_exists('feed_sort_order')) {
    /**
     * 按当前排序档位给 SQL 排序串（只有热门能落到 SQL，其余走 feed_sort_apply）。
     */
    function feed_sort_order(string $default = 'create_time desc, id desc'): string
    {
        try {
            return \app\service\FeedSort::orderSql($default);
        } catch (\Throwable $e) {
            return $default;
        }
    }
}

if (!function_exists('plugin_badge')) {
    /**
     * 后台插件菜单角标：插件在 hooks/admin_badge.php 里 echo 一个数字即可。
     * 传入当前菜单网址，插件据此决定要不要出数字。
     */
    function plugin_badge(string $menuUrl): int
    {
        $n = 0;
        try {
            foreach (\app\service\PluginManager::enabled() as $plugin) {
                $file = root_path() . 'plugins/' . $plugin . '/hook/admin_badge.php';
                if (!is_file($file)) {
                    continue;
                }
                ob_start();
                include $file;
                $out = trim((string) ob_get_clean());
                if ($out !== '' && ctype_digit($out)) {
                    $n += (int) $out;
                }
            }
        } catch (\Throwable $e) {
        }
        return $n;
    }
}

if (!function_exists('seo_page_title')) {
    /**
     * 生成不重复站点名的页面标题：
     * 后台自定义 seo_title 可能已经带了站点名，直接再拼一次会出现「标题 - 站点名 - 站点名」。
     */
    function seo_page_title(string $title): string
    {
        $title = trim($title);
        $site  = trim((string) setting('site_name', ''));
        if ($title === '') {
            return $site;
        }
        if ($site === '' || mb_strpos($title, $site) !== false) {
            return $title;
        }
        return $title . ' - ' . $site;
    }
}

if (!function_exists('csrf_token')) {
    /** 后台表单 CSRF Token（与 \app\middleware\Csrf 共用同一会话值） */
    function csrf_token(): string
    {
        $token = (string) session('csrf_token');
        if ($token === '') {
            $token = bin2hex(random_bytes(16));
            session('csrf_token', $token);
        }
        return $token;
    }
}
