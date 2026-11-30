# AI 写作与知识库（plugin-ai）

给 Modera CMS 增加一套可配置的 AI 能力：后台按上传资料写文章 / 产品介绍 / 润色摘要，前台只面向访客做本站知识库问答，不开放写稿。

## 目录说明

- 源码：`plugins/ai/`
- 应用市场包：`plugin-ai.zip`（市场分支 `plugins/plugin-ai.zip`，包内根目录为 `ai/`）
- 后台「应用市场」或「模块中心」上传 `plugin-ai.zip` 安装；也可以直接把 `plugins/ai/` 放进站点后，在「插件扩展」里启用。

## 功能

### 后台

- 模型服务可填：本机 Ollama、局域网 Ollama，或任意 OpenAI 兼容 API（DeepSeek、通义、智谱、Moonshot、OpenAI 等）
- 配置项：接口地址、路径、模型名、API Key、超时、温度、最大输出、系统提示词
- 三个动作：
  - 生成文章
  - 生成产品介绍
  - 润色 / 摘要（可选择已有文章，也可粘贴文本）
- 写作资料上传：支持 `.txt` / `.md` / `.csv` / `.docx` / `.xlsx` / `.pptx`；服务端提取纯文本后拼入提示词，AI 主要依据资料写作
  - 单文件上限 20MB，提取文本上限 12000 字，超出部分截断并在界面标注
  - 旧版 `.doc` / `.xls` / `.ppt` 不支持，请在 Office / WPS 中另存为新格式
  - 文章主题、产品名称可以留空，由文件名或资料首行推导
- 生成结果先预览，标题、摘要、正文、SEO 都可改；正文直接使用系统富文本编辑器（WangEditor / Vditor，由编辑器插件切换），不是原始 HTML 文本框
- 支持“生成并直接入库”，状态可选发布或草稿
- 调用日志：类型、模型、耗时、状态、错误、提示词摘要

### 前台

- `/ai`：只做站内知识问答（响应式，不依赖主题）
- 右下角悬浮按钮：通过 `hook/front_footer.php` 挂到主题；主题需调用 `plugin_hook('front_footer')`
- `POST /ai/ask`：站内知识库问答
- 前台不提供 `/ai/write` 与写稿表单，写稿只在后台完成
- IP 限流，默认 15 次/小时
- 与「在线客服」同处右下角时，AI 按钮会自动上移；客服面板打开时 AI 按钮自动隐藏，避免遮挡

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

## 资料文件提取

`plugins/ai/service/SourceFile.php`：

- `.txt/.md/.csv`：识别 UTF-8 / GB18030 / GBK / BIG5 / UTF-16，统一转 UTF-8
- `.docx`：读取 `word/document.xml`，保留段落、表格单元格与换行
- `.xlsx`：读取 `xl/sharedStrings.xml` 与 `xl/worksheets/sheetN.xml`，按行/列输出
- `.pptx`：读取 `ppt/slides/slideN.xml` 中的 `<a:t>` 文本，按页输出
- 单文件 20MB、提取 12000 字上限；超过部分截断，响应中返回 `truncated` 与 `used_chars`
- 解析失败会返回“资料读取失败：具体原因”，不会静默继续生成

## 模型接口

- Ollama：`base_url=http://127.0.0.1:11434`，路径留空自动走 `/api/chat`
- OpenAI 兼容：
  - `base_url=https://api.deepseek.com` → 自动补 `/v1/chat/completions`
  - `base_url=https://api.openai.com/v1` → 自动补 `/chat/completions`
  - 也可以直接填完整 `/chat/completions` 路径

API Key 只存在 `tp_plugin.config`，不会输出到前台页面或前端 JS。后台设置里显示“已保存，尾号 xxxx”。

## 安装与启用

1. 后台「应用市场」或「模块中心」上传 `plugin-ai.zip`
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

`POST /ai/ask` 直接返回回答与来源，前台不提供写稿接口；后台写稿走 `/admin/plugin/ai/generate`，返回 `draft`、`saved` 与 `source` 资料元信息。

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
- 前台 `/ai`、`/ai/ask` 正常，页面已移除写稿入口
- 后台已实测上传 `.txt`、`.docx`、`.xlsx`、`.pptx`，均能提取文本并按资料生成
- 文章主题 / 产品名称留空时，可由上传文件名或资料首行推导
- 首页悬浮入口注入成功，与在线客服按钮不重叠
- 入库后 `status/category/slug/SEO/时间` 正确，页面缓存已清理
- 后台文章原生保存已切到 `ArticleService`

## 版本

- `1.1.1`：正文预览改用系统编辑器（依赖编辑器插件的 `window.ModeraEditor.instances[字段名]` API；插件未启用时回落内置 WangEditor）；修复未选择资料文件时生成接口返回 500
- `1.1.0`：前台只保留 `/ai` 站内问答；后台支持上传 txt / md / csv / docx / xlsx / pptx 资料写作
