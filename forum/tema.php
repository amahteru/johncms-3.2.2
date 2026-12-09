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

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ('../incfiles/head.php');
$tm = array();
$delf = opendir("temtemp");
while ($tt = readdir($delf)) {
    if ($tt != "." && $tt != ".." && $tt != 'index.php') {
        $tm[] = $tt;
    }
}
closedir($delf);
$totalt = count($tm);
for ($it = 0; $it < $totalt; $it++) {
    $filtime[$it] = filemtime("temtemp/$tm[$it]");
    $tim = time();
    $ftime1 = $tim - 300;
    if ($filtime[$it] < $ftime1) {
        unlink("temtemp/$tm[$it]");
    }
}
if (empty ($_GET['id'])) {
    echo "错误！<br/><a href='?'>返回论坛</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
$type = db_query("select * from `forum` where id= ?", array ($id));
$type1 = $type->fetch();
if (!$type1 || $type1['type'] != "t" || ($type1['close'] == 1 && $rights < 7)) {
    echo '<div class="rmenu"><p>主题不存在或已删除！<br /><a href="?">返回论坛</a></p></div>';
    require_once ("../incfiles/end.php");
    exit;
}
if (isset ($_POST['submit'])) {
    $tema = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `type` = 'm'" . ($rights >= 7 ? '' : " AND `close` != '1'") . " ORDER BY `id` ASC", array ($id));
    $mod = intval($_POST['mod']);
    switch ($mod) {
        case 1 :
            $text = $type1['text'] . "\r\n\r\n";
            while ($arr = $tema->fetch()) {
                $txt_tmp = str_replace("[c]", "引用：{", $arr['text']);
                $txt_tmp = str_replace("[/c]", "} - 回复：", $txt_tmp);
                $txt_tmp = str_replace("&quot;", "\"", $txt_tmp);
                $txt_tmp = str_replace("[l]", "", $txt_tmp);
                $txt_tmp = str_replace("[l/]", "-", $txt_tmp);
                $txt_tmp = str_replace("[/l]", "", $txt_tmp);
                $stroka = $arr['from'] . '(' . date("Y-m-d H:i", $arr['time']) . ")\r\n" . $txt_tmp . "\r\n\r\n";
                $text .= $stroka;
            }
            $num = "$realtime$id";
            $fp = fopen("temtemp/$num.txt", "wb");
            flock($fp, LOCK_EX);
            fputs($fp, "$text\r\n");
            fflush($fp);
            flock($fp, LOCK_UN);
            fclose($fp);
            @ chmod("temtemp/$num.txt", 0777);
            echo "<a href='?act=loadtem&amp;n=" . $num . "'>下载</a><br/>下载链接 5 分钟内有效！<br/><a href='?'>返回论坛</a><br/>";
            break;

        case 2 :
            $text =
            "<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN'><html><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8'>
<title>论坛</title>
<style type='text/css'>
body { color: #000000; background-color: #FFFFFF }
div { margin: 1px 0px 1px 0px; padding: 5px 5px 5px 5px;}
.b {background-color: #FFFFFF; }
.c {background-color: #EEEEEE; }
.quote{font-size: x-small; padding: 2px 0px 2px 4px; color: #878787; border-left: 3px solid #c0c0c0;
}
</style></head>
      <body><p><b><u>$type1[text]</u></b></p>";
            $i = 1;
            while ($arr = $tema->fetch()) {
                $d = $i / 2;
                $d1 = ceil($d);
                $d2 = $d1 - $d;
                $d3 = ceil($d2);
                if ($d3 == 0) {
                    $div = "<div class='b'>";
                }
                else {
                    $div = "<div class='c'>";
                }
                $txt_tmp = htmlentities($arr['text'], ENT_QUOTES, 'UTF-8');
                $txt_tmp = tags($txt_tmp);
                $txt_tmp = preg_replace('#\[c\](.*?)\[/c\]#si', '<div class="quote">\1</div>', $txt_tmp);
                $txt_tmp = str_replace("\r\n", "<br/>", $txt_tmp);
                $stroka = "$div <b>$arr[from]</b>(" . date("Y-m-d H:i", $arr['time']) . ")<br/>$txt_tmp</div>";
                $text = "$text $stroka";
                ++$i;
            }
            $text = $text . '<p>本主题下载自站点论坛：<b>' . $copyright . '</b></p></body></html>';
            $num = "$realtime$id";
            $fp = fopen("temtemp/$num.htm", "wb");
            flock($fp, LOCK_EX);
            fputs($fp, "$text\r\n");
            fflush($fp);
            flock($fp, LOCK_UN);
            fclose($fp);
            @ chmod("temtemp/$num.htm", 0777);
            echo "<a href='?act=loadtem&amp;n=" . $num . "'>下载</a><br/>下载链接 5 分钟内有效！<br/><a href='?'>返回论坛</a><br/>";
            break;
    }
}
else {
    echo "<p>选择下载格式<br/><form action='?act=tema&amp;id=" . $id .
    "' method='post'><br/><select name='mod'>
	<option value='1'>.txt</option>
	<option value='2'>.htm</option>
	</select><input type='submit' name='submit' value='Ok!'/><br/></form></p>";
}

?>