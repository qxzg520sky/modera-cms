# AI 写作与知识库（plugin-ai）

给 Modera CMS 增加一套可配置的 AI 能力：后台写文章 / 产品介绍 / 润色摘要，前台基于本站资料做私有知识库问答。

## 目录说明

本 CMS 的运行时模块目录是 `plugins/`，不是 `modules/`：

- 源码：`plugins/ai/`
- 分发包：`modules/store/plugin-ai.zip`
- `modules/store/` 只是安装包仓库，不参与运行时加载

后台「模块中心」上传 `plugin-ai.zip` 即可安装；也可以直接把 `plugins/ai/` 放进站点后，在「插件扩展」里启用。

## 功能

### 后台

- 模型服务可填：本机 Ollama、局域网 Ollama，或任意 OpenAI 兼容 API（DeepSeek、通义、智谱、Moonshot、OpenAI 等）
- 配置项：接口地址、路径、模型名、API Key、超时、温度、最大输出、系统提示词
- 三个动作：
  - 生成文章
  - 生成产品介绍
  - 润色 / 摘要（可选择已有文章，也可粘贴文本）
- 生成结果先预览，可修改标题、摘要、正文 HTML、SEO 后再入库
- 支持“生成并直接入库”，状态可选发布或草稿
- 调用日志：类型、模型、耗时、状态、错误、提示词摘要

### 前台

- `/ai`：问答 + 写稿入口（响应式，不依赖主题）
- 右下角悬浮按钮：通过 `hook/front_footer.php` 挂到主题；主题需调用 `plugin_hook('front_footer')`
- `POST /ai/ask`：站内知识库问答
- `POST /ai/write`：生成文章 / 产品初稿，仅返回预览，不写库
- IP 限流，默认 15 次/小时

## 文章入库：统一走 ArticleService

新增 `app/service/ArticleService.php`，后台文章管理也改为调用它：

```php
\app\service\ArticleService::save([
    'category_id' => 5,
    'title'       => '标题',
    'summary'     => '摘要，可留空自动截取',
    'content'     => '<p>正文 HTML</p>',
    'status'      => 1,
], ['author' => 'admin']);
```

服务内统一处理：

- 栏目必须存在
- slug 自动生成、避免重复；含中文标题时用时间 slug，不再生成半截英文
- 摘要为空自动从正文截取
- `seo_title` / `seo_description` 为空自动补默认值
- 状态、置顶、排序、时间字段规范化
- 多语言字段按需保存
- 入库后清理页面缓存和 AI 知识库索引缓存

因此 AI 生成的文章和后台手写文章走同一套规则，不会绕过栏目、SEO、缓存流程。

## 知识库检索

`plugins/ai/service/Knowledge.php`：

1. 读取已发布单页 `tp_page` + 已发布文章 `tp_article`
2. 去 HTML、按 700 字切块（100 字重叠）
3. 中文按 2 字滑窗 + 英文词做关键词打分，标题权重更高
4. 按来源去重，最多取 `kb_limit` 个片段
5. 拼成提示词交给模型，回答附带来源链接

索引缓存在 `runtime/ai_kb.json`，默认 10 分钟过期；文章入库、手动重建都会刷新。

> 默认**写作时不注入站内资料**（`kb_write=0`），避免小模型把资料里的其他产品/案例串进正文。需要让文章引用站内资料时，可在后台打开。
>
> 知识库问答始终使用站内资料（`kb_enabled=1`）。

## 模型接口

- Ollama：`base_url=http://127.0.0.1:11434`，路径留空自动走 `/api/chat`
- OpenAI 兼容：
  - `base_url=https://api.deepseek.com` → 自动补 `/v1/chat/completions`
  - `base_url=https://api.openai.com/v1` → 自动补 `/chat/completions`
  - 也可以直接填完整 `/chat/completions` 路径

API Key 只存在 `tp_plugin.config`，不会输出到前台页面或前端 JS。后台设置里显示“已保存，尾号 xxxx”。

## 安装与启用

1. 后台「模块中心」上传 `modules/store/plugin-ai.zip`
2. 安装后在「插件扩展」启用；启用执行 `install.php`，创建 `tp_ai_log`
3. 进入「AI 写作与知识库」：
   - 先点“测试模型连接”
   - 按需调整模型名、超时、温度
   - 需要知识库时点“立即重建索引”
4. 前台访问 `/ai`

停用只清索引缓存，保留配置和日志；卸载才会删除日志表。

## 接口返回示例

`POST /ai/ask`：

```json
{
  "ok": true,
  "answer": "……",
  "sources": [
    {"title": "视觉引导装配单元 VG-300", "url": "/a/2", "type": "article", "category": "智能装备"}
  ],
  "model": "qwen2.5-coder:3b",
  "remaining": 14
}
```

`POST /ai/write`：

```json
{
  "ok": true,
  "draft": {
    "title": "……",
    "summary": "……",
    "content_html": "<h2>……</h2><p>……</p>",
    "seo_title": "……",
    "seo_keywords": "……",
    "seo_description": "……"
  },
  "model": "qwen2.5-coder:3b"
}
```

## 排错

- **连接失败**：确认 `ollama serve` 已启动，`http://127.0.0.1:11434/api/tags` 能返回模型列表；Windows 下 PHP 要启用 `curl`
- **返回空内容**：换模型或降低上下文；小模型长提示容易截断
- **生成串题**：关闭“写作时注入资料”，或减少 `kb_limit`
- **前台 429**：触发了 IP 限流，可在模型设置里调高 `rate_limit`，或清理 `runtime/ai_rate.json`
- **HTTPS 证书错误**：项目已带 `app/service/cacert.pem`；自建网关无证书时会退化为不校验证书，生产建议补齐 CA

## 数据表

`tp_ai_log`：

| 字段 | 说明 |
| --- | --- |
| kind | 调用类型：test / generate_article / generate_product / generate_polish / front_ask |
| model | 模型名 |
| prompt / response | 提示词与返回内容（截断保存） |
| status | ok / fail |
| error | 错误信息 |
| ip / admin_id | 来源 |
| create_time | 时间 |

日志可在后台关闭；关闭后不写入，但表保留。

## 已验证

- 本机 `qwen2.5-coder:3b` / Ollama `/api/chat` 连接成功
- 生成文章预览、生成并入库草稿、预览修改后更新
- 产品介绍生成不再编造未提供的参数（提示词已加约束）
- 已有文章摘要润色，正文保留
- 前台 `/ai`、`/ai/ask`、`/ai/write` 正常
- 首页悬浮入口注入成功
- 入库后 `status/category/slug/SEO/时间` 正确，页面缓存已清理
- 后台文章原生保存已切到 `ArticleService`
