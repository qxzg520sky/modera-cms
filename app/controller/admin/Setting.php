<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\model\Setting as SettingModel;
use app\service\ArticleService;

class Setting extends Base
{
    public function index()
    {
        return $this->view('setting/index', [
            'active'    => 'setting',
            'pageTitle' => '系统设置',
            's'         => SettingModel::allSettings(),
        ]);
    }

    public function save()
    {
        $fields = [
            'site_name', 'site_slogan', 'site_keywords', 'site_description', 'site_logo',
            'site_icp', 'site_copyright', 'site_phone', 'site_email', 'site_address',
            'article_page_size', 'mobile_enable',
            'comment_page_size', 'comment_order', 'comment_reply_depth',
            'comment_close_days', 'comment_interval', 'comment_blacklist',
            'upload_image_ext', 'upload_image_max_size', 'upload_image_max_edge', 'upload_image_quality',
            'upload_attachment_ext', 'upload_attachment_max_size',
        ];
        $data = [];
        // 复选框没提交就是关闭
        foreach (['comment_enable', 'comment_moderation', 'comment_require_email', 'comment_require_url', 'comment_gravatar'] as $cb) {
            $data[$cb] = (string) $this->request->post($cb, '0') === '1' ? '1' : '0';
        }
        foreach ($fields as $field) {
            $data[$field] = (string) $this->request->post($field, '');
        }
        if ($data['site_name'] === '') {
            $data['site_name'] = '我的企业网站';
        }
        $data['comment_page_size'] = (string) max(1, (int) $data['comment_page_size']);
        $data['comment_reply_depth'] = (string) max(1, (int) $data['comment_reply_depth']);
        $data['comment_close_days'] = (string) max(0, (int) $data['comment_close_days']);
        $data['comment_interval'] = (string) max(0, (int) $data['comment_interval']);
        $data['upload_image_max_size'] = (string) max(1, (float) $data['upload_image_max_size']);
        $data['upload_image_max_edge'] = (string) max(0, (int) $data['upload_image_max_edge']);
        $data['upload_image_quality'] = (string) min(95, max(50, (int) $data['upload_image_quality']));
        $data['upload_attachment_max_size'] = (string) max(1, (float) $data['upload_attachment_max_size']);

        // 永久链接前缀：文章 / 栏目 / 单页
        $defaults = ['post' => 'a', 'cat' => 'c', 'page' => 'p'];
        $labels   = ['post' => '文章', 'cat' => '栏目', 'page' => '单页'];
        $reserved = [
            'admin', 'theme', 'static', 'search', 'install', 'upload', 'uploads', 'api',
            'sitemap', 'robots', 'feed', 'runtime', 'public', 'plugins', 'mobile', 'index',
        ];

        $prefixes = [];
        foreach ($defaults as $type => $default) {
            $value = strtolower(trim((string) $this->request->post('permalink_' . $type . '_prefix', $default)));
            $value = trim($value, '/');
            if ($value === '') {
                $value = $default;
            }

            if (!preg_match('/^[a-z0-9][a-z0-9_-]{0,29}$/', $value)) {
                return $this->back('/admin/setting', $labels[$type] . '前缀只能用小写字母、数字、- 和 _，且不能以符号开头');
            }
            if (in_array($value, $reserved, true)) {
                return $this->back('/admin/setting', '「' . $value . '」是系统占用的地址，不能作为' . $labels[$type] . '前缀');
            }
            if (in_array($value, $prefixes, true)) {
                return $this->back('/admin/setting', '文章、栏目、单页三个前缀不能重复');
            }

            $prefixes[$type]            = $value;
            $data['permalink_' . $type . '_prefix'] = $value;
        }

        // 只有前缀真的变了才清缓存，避免每次保存站点信息都把页面缓存清一遍
        $changed = false;
        foreach ($prefixes as $type => $value) {
            if ((string) setting('permalink_' . $type . '_prefix', $defaults[$type]) !== $value) {
                $changed = true;
            }
        }

        SettingModel::saveMany($data);

        if ($changed) {
            ArticleService::clearCaches();
        }

        return $this->back('/admin/setting', $changed ? '设置已保存，永久链接已生效（旧地址会自动 301 到新地址）' : '设置已保存');
    }
}

