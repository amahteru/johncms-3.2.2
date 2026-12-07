<?php


define('_IN_JOHNCMS', 1);

require_once ("../incfiles/core.php");
header('content-type: application/rss+xml');
echo '<?xml version="1.0" encoding="utf-8"?>
<rss version="2.0" xmlns:dc="http://purl.org/dc/elements/1.1/"><channel>
<title>' . $copyright . ' | 站点新闻</title>
<link>' . $home .
'</link>
<description>站点新闻</description>
<language>zh-CN</language>
<webMaster>' . $emailadmina . '</webMaster> ';

$req = db_query("SELECT * FROM `news` ORDER BY `time` DESC LIMIT 15");
if ($req->rowCount() > 0) {
    while ($res = $req->fetch()) {
        echo '
	<item>
<title>新闻：' . $res['name'] . '</title>
<link>' . $home . '/str/news.php</link>
<author>' . $res['avt'] . '</author>
<description>' . $res['text'] . '</description>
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
<title>文库：' . $res['name'] . '</title>
<link>' . $home . '/library/index.php?id=' . $res['id'] . '</link>
<author>' . $res['avtor'] . '</author>
<description>' . $res['announce'] .
        '</description>
<pubDate>' . date('r', $res['time']) . '</pubDate>
	</item>';
    }
}

echo '</channel></rss>';

?>