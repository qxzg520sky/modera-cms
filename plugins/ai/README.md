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
- 单文档批量拆分：一份资料生成多篇文章，默认全部进草稿
  - 批次记录来源文件名、来源正文、内容哈希、来源字数、生成篇数和文章角度
  - 每篇文章项记录“第几篇 / 角度 / 文章 ID / 字数 / 状态”，文章后续编辑也不会丢来源
  - 逐篇顺序生成，每篇单独入库；某篇失败只记录该篇错误，不影响其它篇
  - 单批上限 20 篇，建议 3-6 篇；超过 8 篇时前端二次确认，后台固定显示低质重复风险警告
  - 正文少于 400 字的文章会标记“偏薄”，方便人工优先处理
- 发布计划：只对已生成并保存为草稿的文章定时发布，不在定时任务里调用模型
  - 支持首次发布时间、间隔分钟、每次发布篇数、启用/暂停
  - 后台打开时补跑到期计划（可关闭 `schedule_auto`），生产环境用带令牌的 Cron URL
  - 草稿发完后自动暂停计划，避免空转
- 调用日志：类型、模型、耗时、状态、错误、提示词摘要

### 前台

- `/ai`：只做站内知识问答（响应式，不依赖主题）
- 右下角悬浮按钮：通过 `hook/front_footer.php` 挂到主题；主题需调用 `plugin_hook('front_footer')`
- `POST /ai/ask`：站内知识库问答
- 前台不提供 `/ai/write` 与写稿表单，写稿只在后台完成
- IP 限流，默认 15 次/小时
- 与「在线客服」同处右下角时，AI 按钮会自动上移；客服面板打开时 AI 按钮自动隐藏，避免遮挡

## 批量生成与定时发布

### 批次拆分

后台「批量生成」把一份资料拆成 N 篇，核心不是“复制 N 次”，而是给每篇一个不同角度：

1. 上传或粘贴来源资料，创建批次
2. 系统保存完整来源正文、文件名、内容哈希和来源字数
3. 按“文章角度”逐篇生成；留空时自动分配通用角度
4. 提示词会明确告诉模型“本篇是同一资料的第 i/N 篇、唯一角度是什么、同批其它角度有哪些”，并禁止复用其它篇的标题、开头和段落
5. 每篇生成后立刻通过 `ArticleService` 入库，默认 `status=0`（草稿）

批次状态：`draft` 生成中、`finished` 已完成。每篇状态：`pending` / `draft` / `published` / `failed`。

### 质量边界

一份资料能支撑的独立角度有限。系统默认把上限压到 20 篇，并建议 3-6 篇；超过 8 篇会二次确认。后台固定提示：

> 同一份资料拆太多，标题、开头和段落会高度相似，读者和搜索引擎都会认为是低质重复内容。默认全部进草稿，就是为了逐篇删改；不建议长期用“直接发布 + 高频定时发布”堆量。

批量生成仍会逐篇调用模型，3 篇短稿在本机 `qwen2.5:3b-instruct` 上约 24-39 秒/篇。

### 发布计划

- 只选 `status=draft` 且有 `article_id` 的批次项
- 计划保存：批次、首次发布时间、间隔分钟、每次篇数、上次/下次运行、累计发布数、启用状态
- 发布动作只把文章 `status` 置 1，并更新批次项为 `published`；不重新生成正文
- 打开后台时最多补跑 3 个到期计划；Cron 入口最多补跑 20 个
- 草稿发完后计划自动暂停

Cron URL：

```text
https://你的域名/ai/schedule/run?token=后台自动生成的令牌
```

令牌保存在 `tp_plugin.config.schedule_token`。Cron 建议每 5-10 分钟访问一次；URL 带访问权限，不要发到公开页面。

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
2. 安装后在「插件扩展」启用；启用执行 `install.php`，创建 `tp_ai_log`、`tp_ai_batch`、`tp_ai_batch_item`、`tp_ai_schedule`
3. 进入「AI 写作与知识库」：
   - 先点“测试模型连接”
   - 按需调整模型名、超时、温度
   - 需要知识库时点“立即重建索引”
4. 前台访问 `/ai`

停用只清索引缓存，保留配置、日志和批次数据；卸载会删除四张 AI 表。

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

`tp_ai_batch` 批次表：

| 字段 | 说明 |
| --- | --- |
| name / source_name | 批次名称、来源文件名 |
| source_hash / source_chars / source_excerpt | 来源内容哈希、字数、摘要 |
| source_text | 完整来源正文（截断后入库） |
| category_id / total | 目标栏目、计划生成篇数 |
| generated / failed / status | 已生成、失败、批次状态 |
| publish_mode | draft / publish |
| tone / length / keywords / instruction / model / temperature | 写作参数 |
| angles | 本批使用的角度列表（JSON） |
| admin_id / create_time / update_time | 创建者与时间 |

`tp_ai_batch_item` 单篇表：

| 字段 | 说明 |
| --- | --- |
| batch_id / seq | 所属批次、第几篇 |
| angle | 本篇角度 |
| title / article_id / chars | 标题、入库文章 ID、正文字数 |
| status | pending / draft / published / failed |
| error | 失败原因 |

`tp_ai_schedule` 发布计划表：

| 字段 | 说明 |
| --- | --- |
| batch_id | 只发布这个批次里的草稿 |
| start_at / interval_minutes / per_run | 首次时间、间隔分钟、每次篇数 |
| next_run_at / last_run_at | 下次、上次运行 |
| run_count / enabled | 累计发布篇数、是否启用 |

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
- 批量生成：同一份 Canvas 封面资料拆成 3 篇（规则与方法 / 性能与 SEO / 设计取舍），分别入库为草稿，标题和开头不同，提示词已禁止复用同批标题、开头和段落
- 直接发布模式：单篇生成后状态直接为已发布
- 定时发布：创建计划、后台补跑、Cron 鉴权均通过；令牌错误返回 403
- 生成正文中的转义 HTML 会自动还原一次，不再出现 `&amp;lt;p&amp;gt;` 双重转义
- 插件页面新增「批量生成」「发布计划」两个 tab；后台窄窗口下表单不再被挤成一行

## 版本

- `1.2.0`：新增单文档批量拆分（批次 + 逐篇生成 + 来源追踪 + 草稿/直接发布）、发布计划与带令牌 Cron；生成正文自动还原转义 HTML；草稿发完自动暂停计划；后台新增批量与计划面板
- `1.1.1`：正文预览改用系统编辑器（依赖编辑器插件的 `window.ModeraEditor.instances[字段名]` API；插件未启用时回落内置 WangEditor）；修复未选择资料文件时生成接口返回 500
- `1.1.0`：前台只保留 `/ai` 站内问答；后台支持上传 txt / md / csv / docx / xlsx / pptx 资料写作
