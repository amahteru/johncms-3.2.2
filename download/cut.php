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

require_once ("../incfiles/mp3.php");
require_once ("../incfiles/head.php");
$mp = array();
$delmp3 = opendir("$filesroot/mp3temp");
while ($muzd = readdir($delmp3)) {
    if ($muzd != "." && $muzd != ".." && $muzd != "index.php") {
        $mp[] = $muzd;
    }
}
closedir($delmp3);
$totalmp = count($mp);
for ($imp = 0; $imp < $totalmp; $imp++) {
    $filtime[$imp] = filemtime("$filesroot/mp3temp/$mp[$imp]");
    $tim = time();
    $ftime1 = $tim - 300;
    if ($filtime[$imp] < $ftime1) {
        unlink("$filesroot/mp3temp/$mp[$imp]");
    }
}
$rand = rand(1, 999);
$fid = !empty ($_POST['fid']) ? intval($_POST['fid']) : 0;
$muz1 = false;
if (!empty ($_GET['id'])) {
    $id = intval($_GET['id']);
    $muz = db_query("select * from `download` where type = 'file' and id = ?", array ($id));
    $muz1 = $muz->fetch();
}
if (!isset ($_POST['a']) || empty ($_POST['a'])) {
    $_SESSION['rand'] = $rand;
    print "<form action='?act=cut' method='post'>";
    $id3 = new MP3_Id();
    if ($muz1) {
        $result = $id3->read("$muz1[adres]/$muz1[name]");
        $result = $id3->study();
        echo "剪辑文件 " . htmlentities($muz1['name'], ENT_QUOTES, 'UTF-8') . "<br/>";
        if ($id3->getTag('bitrate') == "0") {
            echo "无法识别编码格式<br/>仅支持按大小剪辑<br/>";
        }
    }
    echo "<input type='hidden' name='fid' value='" . $id . "'/>剪辑方式：<br/>
<select title='选择方式' name='way'>
<option value='size'>按大小</option>";
    if ($id3->getTag('bitrate') != 0) {
        echo "<option value='time'>按时间</option>";
    }
    echo "</select><br/>
起始位置（KB 或秒）：<br/>
<input type='text' title='片段起点' name='s'/><br/>
<input type='hidden' name='rnd' value='" . $rand .
    "'/>
结束位置（KB 或秒）：<br/>
<input type='text' title='片段终点' name='p'/><br/>
<input type='submit' name='a' value='剪辑'/>
</form>";

    if (!empty ($id)) {
        echo "<a href='?act=view&amp;file=" . $id . "'>返回文件</a><br/>";
    }
}
else {
    $s = intval($_POST['s'] ?? 0);
    $p = intval($_POST['p'] ?? 0);
    $way = check(trim($_POST['way'] ?? ''));
    $error = 0;
    $muz1 = db_query("select * from `download` where type = 'file' and id = ?", array ($fid))->fetch();
    $local_file = $muz1 ? "$muz1[adres]/$muz1[name]" : '';
    if (format($local_file) != 'mp3' || !is_file($local_file)) {
        print "这不是 MP3 文件！<br/>";
        $error = 1;
    }
    if (trim($_POST['s'] ?? '') === '' || $s < 0) {
        print "您尚未输入起始数值！<br/> ";
        $error = 2;
    }
    if ($p <= 0) {
        print "您尚未输入结束数值！<br/> ";
        $error = 2;
    }
    if ($error == 2) {
        echo "<a href='?act=cut&amp;id=" . $fid . "'>修改！</a><br/>";
    }
    if ($error == 0) {
        $randint = rand(10000000, 99999999);
        $randintval = "$randint.mp3";
        $randintval = "$filesroot/mp3temp/$randintval";
        if (copy($local_file, $randintval)) {
            $fp = fopen($randintval, "rb");
            $raz = filesize($randintval);
            if ($way == "size") {
                $s = $s * 1024;
                $p = $p * 1024;
                if ($s > $raz || $s < 0) {
                    $s = 0;
                }
                if ($p > $raz || $p < $s) {
                    $p = $raz;
                }
            }
            else {
                $id3 = new MP3_Id();
                $result = $id3->read($randintval);
                $result = $id3->study();
                $byterate = $id3->getTag('bitrate') / 8;
                if ($byterate > 0) {
                    $secbit = $raz / 1024 / $byterate;
                    if ($s > $secbit || $s < 0) {
                        $s = 0;
                    }
                    if ($p > $secbit || $p < $s) {
                        $p = $secbit;
                    }
                    $s = $s * $byterate * 1024;
                    $p = $p * $byterate * 1024;
                }
                else {
                    $s = 0;
                    $p = $raz;
                }
            }
            $s = intval($s);
            $p = intval($p - $s);
            fseek($fp, $s);
            $filefp = $p > 0 ? fread($fp, $p) : '';
            fclose($fp);
            unlink($randintval);
            if (!empty ($_SESSION['rand'])) {
                file_put_contents($randintval, $filefp);
                print "文件剪辑成功！<br/>链接有效期为 5 分钟<br/>
<a href='?act=mp3&amp;r=" . $randint . "'>下载</a><br/>";

                echo "<a href='?act=cut&amp;id=$fid'>再剪一个！</a><br/>";
                unset ($_SESSION['rand']);
            }
            else {
                print "错误！<br/> <a href='?act=cut&amp;id=$fid'>返回</a><br/>";
            }
        }
        else {
            print "无法读取文件！ <a href='?act=cut&amp;id=$fid'>返回</a><br/>";
        }
    }
}
echo "<a href='?'>返回下载区</a><br/>";

?>