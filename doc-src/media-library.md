# 媒体库与编辑器插入

1.2.6 新增后台「内容 → 媒体库」，地址 `/admin/media`。

## 能做什么

- 展示 `tp_attachment` 里的全部本地媒体：图片、视频、音频、普通附件。
- 登记公开图床直链，外链媒体只保存 URL，不下载、不代理。
- 按类型筛选、按文件名或链接搜索、分页、网格预览。
- 批量上传、拖拽上传、复制链接、删除。
- 文章编辑页和单页编辑页都能打开同一个媒体选择器，点媒体直接进正文。

## 删除保护

删除媒体前会检查 `tp_article.content` 和 `tp_page.content` 是否还引用这个 URL，包括相对地址和当前域名下的绝对地址。被引用时拒绝删除，避免前台文章裂图。要删旧图，先清掉正文里的引用。

本地文件只有 `path` 以 `uploads/` 开头时才会删除物理文件；外链只删记录，不碰站外资源。

## 编辑器行为

- Vditor：HTML 先经 Turndown 转 Markdown；有保存的选区就插到光标附近，没有选区或插入后内容未增长就追加到正文末尾。
- WangEditor：统一追加到正文末尾，避免焦点丢失时 `dangerouslyInsertHtml` 无效。
- 图片插入 `<img>`，音视频插入对应播放器，其他文件插入下载链接。

## 接口

- `GET /admin/media`：媒体库页面
- `GET /admin/media/items`：列表、统计
- `POST /admin/media/upload`：上传，支持多文件
- `POST /admin/media/external`：登记外链
- `POST /admin/media/delete`：删除

返回结构：

```json
{
  "errno": 0,
  "data": {
    "items": [
      {
        "id": 1,
        "name": "photo.jpg",
        "url": "/uploads/202612/photo.jpg",
        "path": "uploads/202612/photo.jpg",
        "ext": "jpg",
        "size": 102400,
        "is_image": 1,
        "is_external": false,
        "kind": "image",
        "full_url": "https://example.com/uploads/202612/photo.jpg"
      }
    ],
    "total": 1,
    "page": 1,
    "pages": 1,
    "stats": {"all": 1, "images": 1, "videos": 0, "audios": 0, "files": 0, "external": 0, "bytes": 102400}
  }
}
```

## 静态资源

- `/static/admin/media-page.css`
- `/static/admin/media-page.js`
- `/static/admin/media-picker.css`
- `/static/admin/media-picker.js`

`route/app.php` 的 `static/admin/:file` 必须允许文件名带连字符：

```php
Route::get('static/admin/:file', 'Index/adminAsset')
    ->pattern(['file' => '[A-Za-z0-9_\-\.]+']);
```

否则 `media-page.js`、`media-picker.js` 会 404。
