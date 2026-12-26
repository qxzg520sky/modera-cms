<?php
declare(strict_types=1);

namespace app\service;

use think\facade\Db;

/**
 * 博客评论：前台展示 + 提交 + 后台审核。
 * 所有开关都读系统设置，评论内容只存纯文本，输出时统一转义。
 */
class CommentService
{
    public static function enabled(): bool
    {
        return (string) setting('comment_enable', '1') === '1';
    }

    /**
     * 前台评论区 HTML；模板通过 article_comments($row) 调用，第三方主题没钩子时由 Index 兜底注入。
     * $articleRow 已由文章页查出时直接传入，避免评论区再查一次文章表。
     */
    public static function section(int $articleId, int $allow = 1, array $articleRow = []): string
    {
        if (!self::enabled() || $allow !== 1 || $articleId <= 0) {
            return '';
        }
        SchemaService::ensure();

        $size = max(1, (int) setting('comment_page_size', '20'));
        $page = max(1, (int) request()->get('cpage', 1));
        $order = (string) setting('comment_order', 'old') === 'new' ? 'desc' : 'asc';

        $roots = Db::name('comment')->where('article_id', $articleId)->where('parent_id', 0)
            ->where('status', 1)->order('id ' . $order)->page($page, $size)->select()->toArray();
        $total = (int) Db::name('comment')->where('article_id', $articleId)->where('parent_id', 0)
            ->where('status', 1)->count();

        $rootIds = array_column($roots, 'id');
        $replies = [];
        if ($rootIds) {
            $rows = Db::name('comment')->where('article_id', $articleId)
                ->whereIn('parent_id', $rootIds)->where('status', 1)->order('id asc')->select()->toArray();
            foreach ($rows as $r) {
                $replies[(int) $r['parent_id']][] = $r;
            }
        }

        $depthMax = max(1, (int) setting('comment_reply_depth', '5'));
        $article  = $articleRow ?: (Db::name('article')->where('id', $articleId)->find() ?: []);
        $closed   = false;
        $closeDays = (int) setting('comment_close_days', '0');
        if ($closeDays > 0 && !empty($article['create_time'])) {
            $closed = strtotime((string) $article['create_time']) + $closeDays * 86400 < time();
        }

        $msg = (string) request()->get('cmsg', '');
        $ok  = (string) request()->get('cok', '');
        $needEmail = (string) setting('comment_require_email', '1') === '1';
        $needUrl   = (string) setting('comment_require_url', '0') === '1';
        $gravatar  = (string) setting('comment_gravatar', '1') === '1';
        $pageUrl   = (string) request()->url(true);
        $listUrl   = (string) request()->baseUrl();

        // 会员登录后评论自动带身份，不用再填昵称邮箱
        $member = [];
        $memberMap = [];
        if (class_exists('\plugins\member\service\Member')) {
            $cfg = \plugins\member\service\Member::cfg();
            if ((string) ($cfg['comment_bind'] ?? '1') === '1') {
                $member = \plugins\member\service\Member::currentMember();
            }
            $memberIds = [];
            foreach ($roots as $r) {
                if ((int) ($r['member_id'] ?? 0) > 0) {
                    $memberIds[] = (int) $r['member_id'];
                }
            }
            foreach ($replies as $items) {
                foreach ($items as $r) {
                    if ((int) ($r['member_id'] ?? 0) > 0) {
                        $memberIds[] = (int) $r['member_id'];
                    }
                }
            }
            if ($memberIds) {
                try {
                    $memberMap = Db::name('member')->whereIn('id', array_values(array_unique($memberIds)))
                        ->column('real_name,username,mobile,level_id', 'id');
                } catch (\Throwable $e) {
                    $memberMap = [];
                }
            }
        }

        ob_start();
        include root_path() . 'app/view/front/comment.php';
        return '<!--modera-comments-section-->' . (string) ob_get_clean();
    }

    /**
     * 提交评论。
     * @return array{ok:bool,msg:string,status:int}
     */
    public static function create(int $articleId, array $in): array
    {
        SchemaService::ensure();

        if (!self::enabled()) {
            return ['ok' => false, 'msg' => '评论功能已关闭', 'status' => 0];
        }
        $article = Db::name('article')->where('id', $articleId)->where('status', 1)->find();
        if (!$article) {
            return ['ok' => false, 'msg' => '文章不存在', 'status' => 0];
        }
        if ((int) ($article['allow_comment'] ?? 1) !== 1) {
            return ['ok' => false, 'msg' => '这篇文章未开启评论', 'status' => 0];
        }

        $closeDays = (int) setting('comment_close_days', '0');
        if ($closeDays > 0 && !empty($article['create_time'])
            && strtotime((string) $article['create_time']) + $closeDays * 86400 < time()) {
            return ['ok' => false, 'msg' => '评论已关闭', 'status' => 0];
        }

        // 蜜罐：真人看不到这个框
        if (trim((string) ($in['website2'] ?? '')) !== '') {
            return ['ok' => false, 'msg' => '提交失败', 'status' => 0];
        }

        $author  = trim(strip_tags((string) ($in['author'] ?? '')));
        $email   = trim((string) ($in['email'] ?? ''));
        $url     = trim((string) ($in['url'] ?? ''));
        $content = trim((string) ($in['content'] ?? ''));
        $parent  = (int) ($in['parent_id'] ?? 0);
        $memberId = 0;

        // 登录会员优先：昵称、邮箱直接取会员资料，不让表单伪造身份
        if (class_exists('\plugins\member\service\Member')) {
            $cfg = \plugins\member\service\Member::cfg();
            if ((string) ($cfg['comment_bind'] ?? '1') === '1') {
                $member = \plugins\member\service\Member::currentMember();
                if ($member) {
                    $memberId = (int) $member['id'];
                    $author = trim((string) ($member['real_name'] ?? ''));
                    if ($author === '') {
                        $author = trim((string) ($member['username'] ?? ''));
                    }
                    if ($author === '') {
                        $author = '会员' . $memberId;
                    }
                    $email = trim((string) ($member['email'] ?? ''));
                    $url   = '';
                }
            }
        }

        if ($author === '') {
            $author = '匿名网友';
        }
        $author = mb_substr($author, 0, 40);
        if ($content === '') {
            return ['ok' => false, 'msg' => '评论内容不能为空', 'status' => 0];
        }
        if (mb_strlen($content) > 2000) {
            return ['ok' => false, 'msg' => '评论太长了，最多 2000 字', 'status' => 0];
        }
        if ($memberId === 0 && (string) setting('comment_require_email', '1') === '1' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'msg' => '请填写有效邮箱', 'status' => 0];
        }
        if ($memberId === 0 && $email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'msg' => '邮箱格式不正确', 'status' => 0];
        }
        if ($memberId === 0 && (string) setting('comment_require_url', '0') === '1' && $url === '') {
            return ['ok' => false, 'msg' => '请填写你的网站地址', 'status' => 0];
        }
        if ($url !== '' && !preg_match('#^https?://#i', $url)) {
            return ['ok' => false, 'msg' => '网站地址要以 http:// 或 https:// 开头', 'status' => 0];
        }

        $ip = (string) request()->ip();

        // 同 IP 发评间隔
        $interval = (int) setting('comment_interval', '60');
        if ($interval > 0) {
            $last = Db::name('comment')->where('ip', $ip)->order('id desc')->find();
            if ($last && strtotime((string) $last['create_time']) + $interval > time()) {
                return ['ok' => false, 'msg' => '评论太快了，请 ' . $interval . ' 秒后再试', 'status' => 0];
            }
        }

        // 父评论必须存在且属于同一篇文章
        if ($parent > 0) {
            $parentRow = Db::name('comment')->where('id', $parent)->where('article_id', $articleId)->where('status', 1)->find();
            if (!$parentRow) {
                return ['ok' => false, 'msg' => '要回复的评论不存在', 'status' => 0];
            }
            // 限制嵌套层数
            $depth = 1;
            $p = $parentRow;
            while ((int) $p['parent_id'] > 0 && $depth < 50) {
                $p = Db::name('comment')->where('id', (int) $p['parent_id'])->find();
                if (!$p) {
                    break;
                }
                $depth++;
            }
            if ($depth >= max(1, (int) setting('comment_reply_depth', '5'))) {
                return ['ok' => false, 'msg' => '回复层数已达上限', 'status' => 0];
            }
        }

        // 敏感词 / 链接过多先转待审
        $status = (string) setting('comment_moderation', '1') === '1' ? 0 : 1;
        $blacklist = (string) setting('comment_blacklist', '');
        if ($blacklist !== '') {
            $words = preg_split('/[\s,，;；]+/u', $blacklist) ?: [];
            foreach ($words as $w) {
                if ($w !== '' && mb_stripos($content, $w) !== false) {
                    $status = 0;
                    break;
                }
            }
        }
        if (preg_match_all('#https?://#i', $content) >= 3) {
            $status = 0;
        }

        $row = [
            'article_id'  => $articleId,
            'parent_id'   => $parent,
            'member_id'   => $memberId,
            'author'      => $author,
            'email'       => $email,
            'url'         => mb_substr($url, 0, 200),
            'content'     => $content,
            'status'      => $status,
            'ip'          => mb_substr($ip, 0, 64),
            'ua'          => mb_substr((string) request()->header('user-agent', ''), 0, 255),
            'create_time' => date('Y-m-d H:i:s'),
        ];
        Db::name('comment')->insert($row);

        return [
            'ok'     => true,
            'msg'    => $status === 1 ? '评论已发布' : '评论已提交，审核后显示',
            'status' => $status,
        ];
    }

    public static function gravatar(string $email, int $size = 44): string
    {
        $hash = md5(strtolower(trim($email)));
        return 'https://www.gravatar.com/avatar/' . $hash . '?s=' . $size . '&d=mp&r=g';
    }
}
