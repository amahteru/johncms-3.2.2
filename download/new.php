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
*/

defined('_IN_JOHNCMS') or die('禁止直接访问');

require_once ("../incfiles/head.php");
echo '<div class="phdr">最新文件</div>';

$old = $realtime - (3 * 24 * 3600);
$req = db_query("SELECT COUNT(*) FROM `download` WHERE `time` > ? AND `type` = 'file'", array ($old));
$total = $req->fetchColumn();
if ($total > 0) {
    $req = db_query("SELECT * FROM `download` WHERE `time` > ? AND `type` = 'file' ORDER BY `time` DESC LIMIT " . $start . "," . $kmess, array ($old));
    $i = 0;
    while ($newf = $req->fetch()) {
        echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
        $fsz = filesize("$newf[adres]/$newf[name]");
        $fsz = round($fsz / 1024, 2);
        $ft = format("$newf[adres]/$newf[name]");
        switch ($ft) {
            case "mp3" :
                $imt = "mp3.png";
                break;
            case "zip" :
                $imt = "rar.png";
                break;
            case "jar" :
                $imt = "jar.png";
                break;
            case "gif" :
                $imt = "gif.png";
                break;
            case "jpg" :
                $imt = "jpg.png";
                break;
            case "png" :
                $imt = "png.png";
                break;
            default :
                $imt = "file.gif";
                break;
        }
        if ($newf['text'] != "") {
            $tx = $newf['text'];
            if (mb_strlen(html_entity_decode(strip_tags($tx), ENT_QUOTES, 'UTF-8')) > 100) {
                $tx = htmlentities(mb_substr(html_entity_decode(str_replace('<br />', ' ', $tx), ENT_QUOTES, 'UTF-8'), 0, 90), ENT_QUOTES, 'UTF-8');

                $tx = "<br/>$tx...";
            }
            else {
                $tx = "<br/>$tx";
            }
        }
        else {
            $tx = "";
        }
        echo '<img src="' . $filesroot . '/img/' . $imt . '" alt=""/><a href="?act=view&amp;file=' . $newf['id'] . '">' . htmlentities($newf['name'], ENT_QUOTES, 'UTF-8') . '</a> (' . $fsz . ' KB)' . $tx . '<br/>';
        $nadir = $newf['refid'];
        $pat = "";
        while ($nadir != "" && $nadir != "0") {
            $dnew = db_query("select * from `download` where type = 'cat' and id = ?", array ($nadir));
            $dnew1 = $dnew->fetch();
            if (!$dnew1) break;
            $pat = "$dnew1[text]/$pat";
            $nadir = $dnew1['refid'];
        }
        $l = mb_strlen($pat);
        $pat1 = mb_substr($pat, 0, $l - 1);
        echo "[$pat1]</div>";
        ++$i;
    }
    echo '<div class="phdr">共计：' . $total . '</div>';
    if ($total > 10) {
        echo '<p>' . pagenav('index.php?act=new&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php" method="get"><input type="hidden" value="new" name="act" /><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
    }
}
else {
    echo "最近三天内没有新文件<br/>";
}
echo "<p><a href='index.php?'>返回分类</a></p>";

?>