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
$mp = array();
$delarc = opendir("$filesroot/arctemp");
while ($zp = readdir($delarc)) {
    if ($zp != "." && $zp != ".." && $zp != "index.php") {
        $mp[] = $zp;
    }
}
closedir($delarc);
$totalmp = count($mp);
for ($imp = 0; $imp < $totalmp; $imp++) {
    $filtime[$imp] = filemtime("$filesroot/arctemp/$mp[$imp]");
    $tim = time();
    $ftime1 = $tim - 300;
    if ($filtime[$imp] < $ftime1) {
        unlink("$filesroot/arctemp/$mp[$imp]");
    }
}
if ($_GET['file'] == "") {
    echo "未选择文件<br/><a href='?'>返回分类</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$file = intval(trim($_GET['file']));
$file1 = db_query("select * from `download` where type = 'file' and id = ?", array ($file));
$file2 = $file1->rowCount();
$adrfile = $file1->fetch();
if (($file2 == 0) || (!is_file("$adrfile[adres]/$adrfile[name]"))) {
    echo "选择文件时出错<br/><a href='?'>返回分类</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$zip = new ZipArchive();
if ($zip->open("$adrfile[adres]/$adrfile[name]") !== true) {
    echo "错误：无法打开压缩包<br/><a href='?'>返回分类</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$sizelist = '';
$sizelist2 = 0;
$savelist = '';
for ($i = 0; $i < $zip->numFiles; $i++) {
    $stat = $zip->statIndex($i);
    $sizelist .= $stat['size'] . '|';
    $sizelist2 += $stat['size'];
    $savelist .= zip_name_utf8($zip, $i) . '|';
}
$zip->close();
$obkb = round($sizelist2 / 1024, 2);

$preview = "$savelist";
$preview = explode("|", $preview);

$count = count($preview) - 1;
echo '<b>' . htmlentities($adrfile['name'], ENT_QUOTES, 'UTF-8') . '</b>' . "<br/>文件总数：$count<br/>解压后大小：$obkb KB<br/>您可以从此压缩包中单独下载文件<hr/>";

if (empty ($_GET['page'])) {
    $page = 1;
}
else {
    $page = intval($_GET['page']);
}
$start = $page * 10 - 10;
if ($count < $start + 10) {
    $end = $count;
}
else {
    $end = $start + 10;
}
for ($i = $start; $i < $end; $i++) {
    $sizefiles = explode("|", $sizelist);
    $selectfile = explode("|", $savelist);
    $path = $selectfile[$i];
    $fname = preg_replace('#.*[\\\\/]#', '', $path);
    $zdir = preg_replace('#[\\\\/]?[^\\\\/]*$#', '', $path);
    $tfl = strtolower(format($fname));
    if (!download_name_ok($fname, $tfl)) {
        echo htmlspecialchars("$zdir/$fname", ENT_QUOTES, 'UTF-8');
    }
    else {
        echo htmlspecialchars($zdir, ENT_QUOTES, 'UTF-8') . '/<a href="?act=arc&amp;file=' . $file . '&amp;f=' . $i . '&amp;start=' . $start . '">' . htmlspecialchars($fname, ENT_QUOTES, 'UTF-8') . '</a>';
    }
    if ($sizefiles[$i] != "0") {
        $sizekb = round($sizefiles[$i] / 1024, 2);
        echo " ($sizekb KB)";
    }

    echo '<br/>';
}
if ($count > 10) {
    echo "<hr/>";
    $ba = ceil($count / 10);
    echo "页码：<br/>";
    if ($start != 0) {
        echo '<a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($page - 1) . '">&lt;&lt;</a> ';
    }
    $asd = $start - 10;
    $asd2 = $start + 20;
    if ($asd < $count && $asd > 0) {
        echo ' <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=1">1</a> .. ';
    }
    $page2 = $ba - $page;
    $pa = ceil($page / 2);
    $paa = ceil($page / 3);
    $pa2 = $page + floor($page2 / 2);
    $paa2 = $page + floor($page2 / 3);
    $paa3 = $page + (floor($page2 / 3) * 2);
    if ($page > 13) {
        echo ' <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . $paa . '">' . $paa . '</a> <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($paa + 1) . '">' . ($paa + 1) .
        '</a> .. <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($paa * 2) . '">' . ($paa * 2) . '</a> <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($paa * 2 + 1) . '">' . ($paa * 2 + 1) . '</a> .. ';
    }
    elseif ($page > 7) {
        echo ' <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . $pa . '">' . $pa . '</a> <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($pa + 1) . '">' . ($pa + 1) . '</a> .. ';
    }
    for ($i = $asd; $i < $asd2;) {
        if ($i < $count && $i >= 0) {
            $ii = floor(1 + $i / 10);

            if ($start == $i) {
                echo " <b>$ii</b>";
            }
            else {
                echo ' <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . $ii . '">' . $ii . '</a> ';
            }
        }
        $i = $i + 10;
    }
    if ($page2 > 12) {
        echo ' .. <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . $paa2 . '">' . $paa2 . '</a> <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($paa2 + 1) . '">' . ($paa2 + 1) .
        '</a> .. <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($paa3) . '">' . ($paa3) . '</a> <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($paa3 + 1) . '">' . ($paa3 + 1) . '</a> ';
    }
    elseif ($page2 > 6) {
        echo ' .. <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . $pa2 . '">' . $pa2 . '</a> <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($pa2 + 1) . '">' . ($pa2 + 1) . '</a> ';
    }
    if ($asd2 < $count) {
        echo ' .. <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . $ba . '">' . $ba . '</a>';
    }
    if ($count > $start + 10) {
        echo ' <a href="index.php?act=zip&amp;file=' . $file . '&amp;page=' . ($page + 1) . '">&gt;&gt;</a>';
    }
    echo "<form action='index.php'>跳转到页：<br/><input type='hidden' name='act' value='zip'/><input type='hidden' name='file' value='" . $file .
    "'/><input type='text' name='page' title='请输入页码'/><br/><input type='submit' title='点击跳转' value='跳转'/></form>";
}

echo '<br/><br/><a href="?act=view&amp;file=' . $file . '">返回文件</a><br/>';

?>