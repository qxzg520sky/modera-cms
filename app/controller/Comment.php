<?php
declare(strict_types=1);

namespace app\controller;

use app\BaseController;
use app\service\CommentService;

class Comment extends BaseController
{
    public function post()
    {
        $id  = (int) $this->request->post('article_id', 0);
        $res = CommentService::create($id, $this->request->post());

        $back = lang_path('/' . permalink_prefix('post') . '/' . $id);
        $q = http_build_query([
            'cok'  => $res['ok'] ? '1' : '0',
            'cmsg' => $res['msg'],
        ]);
        return redirect($back . '?' . $q . '#comments');
    }
}
