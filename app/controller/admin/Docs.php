<?php
declare(strict_types=1);

namespace app\controller\admin;

use app\service\DocLibrary;
use app\service\SchemaService;
use app\service\UploadService;
use think\facade\Db;

class Docs extends Base
{
    protected function initialize()
    {
        parent::initialize();
        SchemaService::ensure();
    }

    public function index()
    {
        return redirect('/admin/media/settings');
    }

    public function upload()
    {
        $files = $this->request->file('file');
        if (!$files) {
            return $this->back('/admin/media/settings', '没有收到文件');
        }
        if (!is_array($files)) {
            $files = [$files];
        }
        $publish = (string) $this->request->post('doc_public', '1') === '1';
        $catId = (int) $this->request->post('doc_category_id', 0);
        $ok = 0;
        $errors = [];
        foreach ($files as $file) {
            if (!$file || !$file->isValid()) {
                $errors[] = '文件无效';
                continue;
            }
            $ext = strtolower(pathinfo((string) $file->getOriginalName(), PATHINFO_EXTENSION));
            if (!DocLibrary::isDocExt($ext)) {
                $errors[] = $file->getOriginalName() . '：不是文档类型';
                continue;
            }
            try {
                $info = UploadService::store($file, 'file');
                $id = (int) Db::name('attachment')->insertGetId([
                    'article_id'  => 0,
                    'name'        => $info['name'],
                    'url'         => $info['url'],
                    'path'        => $info['path'],
                    'ext'         => $info['ext'],
                    'mime'        => $info['mime'],
                    'size'        => $info['size'],
                    'is_image'    => 0,
                    'create_time' => date('Y-m-d H:i:s'),
                ]);
                if ($publish) {
                    DocLibrary::publish($id, [
                        'doc_public'      => 1,
                        'doc_category_id' => $catId,
                        'doc_title'       => (string) pathinfo($info['name'], PATHINFO_FILENAME),
                    ]);
                }
                $ok++;
            } catch (\Throwable $e) {
                $errors[] = $file->getOriginalName() . '：' . $e->getMessage();
            }
        }
        $msg = '已上传 ' . $ok . ' 个文档';
        if ($errors) {
            $msg .= '；' . implode('；', array_slice($errors, 0, 4));
        }
        return $this->back('/admin/media/settings', $msg);
    }

    public function saveSettings()
    {
        $map = [
            'docs_enabled'   => (string) $this->request->post('docs_enabled', '0') === '1' ? '1' : '0',
            'docs_title'     => trim((string) $this->request->post('docs_title', '资料库')),
            'docs_intro'     => trim((string) $this->request->post('docs_intro', '')),
            'docs_per_page'  => (string) max(1, min(60, (int) $this->request->post('docs_per_page', 12))),
            'docs_home_size' => (string) max(0, min(24, (int) $this->request->post('docs_home_size', 6))),
            'docs_ai_enabled'=> (string) $this->request->post('docs_ai_enabled', '0') === '1' ? '1' : '0',
            'docs_nav_show'  => (string) $this->request->post('docs_nav_show', '0') === '1' ? '1' : '0',
        ];
        foreach ($map as $name => $value) {
            $this->saveSetting($name, $value, 'docs');
        }
        return $this->back('/admin/media/settings#settings', '文档库设置已保存');
    }

    public function publish()
    {
        $id = (int) $this->request->post('id', 0);
        try {
            DocLibrary::publish($id, [
                'doc_public'      => $this->request->post('doc_public', 1),
                'doc_category_id' => $this->request->post('doc_category_id', 0),
                'doc_title'       => $this->request->post('doc_title', ''),
                'doc_summary'     => $this->request->post('doc_summary', ''),
                'doc_slug'        => $this->request->post('doc_slug', ''),
                'doc_sort'        => $this->request->post('doc_sort', 0),
            ]);
        } catch (\Throwable $e) {
            return $this->back('/admin/media/settings', $e->getMessage());
        }
        return $this->back('/admin/media/settings', '文档信息已保存');
    }

    public function unpublish()
    {
        $id = (int) $this->request->post('id', 0);
        DocLibrary::unpublish($id);
        return $this->back('/admin/media/settings', '已取消公开并清空索引');
    }

    public function reindex()
    {
        $id = (int) $this->request->post('id', 0);
        $result = DocLibrary::indexOne($id, true);
        if (empty($result['ok'])) {
            return $this->back('/admin/media/settings', '索引失败：' . ($result['message'] ?? '未知错误'));
        }
        $msg = '索引完成，共 ' . (int) ($result['chunks'] ?? 0) . ' 个片段';
        if (!empty($result['warning'])) {
            $msg .= '；' . $result['warning'];
        }
        return $this->back('/admin/media/settings', $msg);
    }

    public function rebuild()
    {
        $result = DocLibrary::rebuildAll(true, 500);
        $msg = '重建完成：成功 ' . $result['ok'] . '，跳过 ' . $result['skip'] . '，失败 ' . $result['fail'];
        if ($result['errors']) {
            $msg .= '；' . implode('；', array_slice($result['errors'], 0, 3));
        }
        return $this->back('/admin/media/settings', $msg);
    }

    public function clear()
    {
        DocLibrary::clearIndex();
        Db::name('attachment')->where('doc_public', 1)->update([
            'doc_indexed_at'  => null,
            'doc_index_hash'  => '',
            'doc_index_chars' => 0,
            'doc_index_error' => '',
            'doc_text'        => null,
        ]);
        return $this->back('/admin/media/settings', '文档索引已清空');
    }

    public function categorySave()
    {
        try {
            DocLibrary::saveCategory([
                'id'          => $this->request->post('id', 0),
                'name'        => $this->request->post('name', ''),
                'slug'        => $this->request->post('slug', ''),
                'description' => $this->request->post('description', ''),
                'sort'        => $this->request->post('sort', 0),
                'status'      => $this->request->post('status', 1),
            ]);
        } catch (\Throwable $e) {
            return $this->back('/admin/media/settings#cats', $e->getMessage());
        }
        return $this->back('/admin/media/settings#cats', '分类已保存');
    }

    public function categoryDelete()
    {
        DocLibrary::deleteCategory((int) $this->request->post('id', 0));
        return $this->back('/admin/media/settings#cats', '分类已删除，文档改为未分类');
    }

    private function saveSetting(string $name, string $value, string $group = 'docs'): void
    {
        $exists = Db::name('setting')->where('name', $name)->find();
        if ($exists) {
            Db::name('setting')->where('name', $name)->update(['value' => $value]);
        } else {
            Db::name('setting')->insert(['name' => $name, 'value' => $value, 'group' => $group]);
        }
    }
}

