# 模块仓库（modules/）

`modules/store/` 只保留默认主题和示例插件的 zip 模块包，避免克隆主程序时一次带走全部模块。其余插件和主题统一放在独立的 `market` 分支，由后台「应用市场」按需下载安装。

后台 **模块中心（/admin/module）** 会扫描这里的 `*.zip`，可以直接「安装 / 安装并启用」。即使把 `themes/default`、`plugins/example` 删掉，模块包仍在，随时能从模块中心重新装回来。

## 目录

```
modules/
└── store/
    ├── theme-default.zip      # 默认企业主题
    └── plugin-example.zip     # 示例插件
```

主仓库当前只保留 1 个默认主题包和 1 个示例插件包。应用市场、会员、商城、AI、客服、统计、备份、缓存等模块，以及其余企业主题与博客主题，都在 `market` 分支的 `catalog.json` 和 `plugins/`、`themes/` 目录中。

## 模块包结构

zip 解压后第一层必须是「模块名」目录，目录里放清单文件：

```
gangtie2/                  # 目录名 = 模块名（英文、数字、下划线、短横线）
├── theme.json             # 主题清单（name/title/version/author/description）
├── screenshot.png
├── index.php ...
└── ...

slider/                    # 插件
├── plugin.json            # 插件清单，可含 config / admin_menu / admin_url
├── install.php            # 可选：安装/启用时执行（建表、建字段）
├── uninstall.php          # 可选：卸载时清理
└── ...
```

## 删除后重装

1. 后台 →「扩展」→ 模块中心；
2. 找到对应模块包，点 **安装**（只解压注册）或 **安装并启用**；
3. 插件安装时会自动执行 `install.php`，随后可在「插件扩展」里停用/启用、配置；
4. 主题安装后到「模板主题」里切换；
5. 也可以把别处下载的模块 zip 直接在模块中心「上传并安装」。

> 删目录只影响代码，不会删除数据库里的栏目、文章、插件配置和插件表。
> 如果要连插件数据一起清理，请在后台先点「卸载」，让 `uninstall.php` 执行完再删目录。
> `default` 与 `example` 也打了包；它们属于内置模块，模块中心会显示「已安装」，一般不需要重装。

## 重新打包（Windows PowerShell）

```powershell
# 单个主题
Compress-Archive -Path themes\default -DestinationPath modules\store\theme-default.zip -Force

# 单个插件
Compress-Archive -Path plugins\example -DestinationPath modules\store\plugin-example.zip -Force
```

批量重打全部主题、插件：

```powershell
$root = 'D:\phpstudy_pro\WWW\tempqiyecms'
Get-ChildItem "$root\themes" -Directory | ForEach-Object {
  Compress-Archive -Path $_.FullName -DestinationPath "$root\modules\store\theme-$($_.Name).zip" -Force
}
Get-ChildItem "$root\plugins" -Directory | ForEach-Object {
  Compress-Archive -Path $_.FullName -DestinationPath "$root\modules\store\plugin-$($_.Name).zip" -Force
}
```
