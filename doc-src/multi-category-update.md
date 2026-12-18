# Modera CMS 多栏目更新（2026-12-11）

## 本次改动

- 后台文章编辑「所属栏目」由单选改为多选，保存到 `tp_article_category` 透视表。
- `tp_article.category_id` 保留为**主栏目**，取多选列表中的第一个，兼容旧主题、旧链接和 SEO 逻辑。
- 前台栏目页（含父栏目聚合子栏目）、后台文章列表筛选、相关阅读均改为同时识别主栏目和副栏目。
- 后台文章列表的栏目列会显示一篇文章的全部栏目，用「、」分隔。
- 删除文章、批量删除文章、删除栏目时同步清理透视表记录。

## 升级方式

直接覆盖 `app/` 下对应文件即可。系统访问前台或后台时会自动执行 `SchemaService`：

1. 创建 `tp_article_category(article_id, category_id, sort_no)`；
2. 按 `tp_article.category_id` 回填老文章的主栏目关系；
3. 写入 `runtime/schema_v4.lock`，不会重复执行。

全新安装由 `Installer` 直接建表，无需手工执行 SQL。

## 手工 SQL（可选）

```sql
CREATE TABLE IF NOT EXISTS `tp_article_category` (
  `article_id` int(10) unsigned NOT NULL DEFAULT '0',
  `category_id` int(10) unsigned NOT NULL DEFAULT '0',
  `sort_no` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`article_id`,`category_id`),
  KEY `idx_cat` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `tp_article_category` (`article_id`,`category_id`,`sort_no`)
SELECT `id`,`category_id`,`sort` FROM `tp_article` WHERE `category_id` > 0;
```

## 验证

- 编辑文章时勾选两个栏目保存，两个栏目页都应出现该文章。
- 再次改为另外两个栏目，原栏目页应移除，新栏目页应出现。
- 文章详情页、后台文章列表、相关阅读不应报错。
