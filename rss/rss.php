<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                             Content Management System              //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@gazenwagen.com                  //
// Олег Касьянов aka AlkatraZ          alkatraz@gazenwagen.com                //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
// Спасибо Esi0n за помощь в написании функции RSS                            //
////////////////////////////////////////////////////////////////////////////////
*/

define('_IN_JOHNCMS', 1);

require_once ("../incfiles/core.php");
header('content-type: application/rss+xml');
$xml_esc = function ($v) {
    return htmlspecialchars(html_entity_decode(strip_tags($v), ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_XML1 | ENT_QUOTES, 'UTF-8');
};
$rss_home = $xml_esc($home);
echo '<?xml version="1.0" encoding="utf-8"?>
<rss version="2.0" xmlns:dc="http://purl.org/dc/elements/1.1/"><channel>
<title>' . $xml_esc($copyright) . ' | 站点新闻</title>
<link>' . $rss_home .
'</link>
<description>站点新闻</description>
<language>zh-CN</language>
<webMaster>' . $xml_esc($emailadmina) . '</webMaster> ';

$req = db_query("SELECT * FROM `news` ORDER BY `time` DESC LIMIT 15");
if ($req->rowCount() > 0) {
    while ($res = $req->fetch()) {
        echo '
	<item>
<title>新闻：' . $xml_esc($res['name']) . '</title>
<link>' . $rss_home . '/str/news.php</link>
<author>' . $xml_esc($res['avt']) . '</author>
<description>' . htmlspecialchars($res['text'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</description>
<pubDate>' . date('r', $res['time']) .
        '</pubDate>
	</item>';
    }
}

$req = db_query("select * from `lib` where `type`='bk' and `moder`='1' order by `time` desc LIMIT 15");
if ($req->rowCount() > 0) {
    while ($res = $req->fetch()) {
        echo '
	<item>
<title>文库：' . $xml_esc($res['name']) . '</title>
<link>' . $rss_home . '/library/index.php?id=' . intval($res['id']) . '</link>
<author>' . $xml_esc($res['avtor']) . '</author>
<description>' . $xml_esc($res['announce']) .
        '</description>
<pubDate>' . date('r', $res['time']) . '</pubDate>
	</item>';
    }
}

echo '</channel></rss>';

?>