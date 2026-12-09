<?php
/**
 * 主题数据过滤：关键词自动内链只改文章正文 $row['content']，
 * 不碰 <title>、面包屑、摘要、H1、导航和页脚。
 */
if (!is_array($value)) {
    return $value;
}
return \plugins\seo\service\Seo::filterThemeData($value);
