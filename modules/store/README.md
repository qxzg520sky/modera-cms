# modules/store

主仓库只保留两个核心模块包，避免克隆或下载主程序时一次带走全部模块：

- `plugin-example.zip`：示例插件，安装后用于开发参考。
- `theme-default.zip`：默认企业主题。

其余插件和主题统一放在独立的 `market` 下载分支：

- 模块目录：<https://gitee.com/51iqx/modera-cms/raw/market/catalog.json>
- 单独下载与安装说明：<https://gitee.com/51iqx/modera-cms/blob/market/README.md>

需要后台在线安装时，先下载 `plugin-market.zip`，在“模块中心”上传安装“应用市场”插件，再从应用市场获取其他模块。

AI 写作与知识库插件 `ai` 也在应用市场，安装包为 `plugins/plugin-ai.zip`，不放在主仓库本目录。
