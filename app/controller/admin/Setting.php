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
        ];
        $data = [];
        foreach ($fields as $field) {
            $data[$field] = (string) $this->request->post($field, '');
        }
        if ($data['site_name'] === '') {
            $data['site_name'] = '我的企业网站';
        }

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

