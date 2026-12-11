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

if ($_GET['file'] == "") {
    require_once ("../incfiles/head.php");
    echo "未选择文件<br/><a href='?'>返回分类</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$file = intval(trim($_GET['file']));
if ($_GET['f'] == "") {
    require_once ("../incfiles/head.php");
    echo "未选择压缩包内的文件<br/><a href='?act=zip&amp;file=" . $file . "'>返回压缩包</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$file1 = db_query("select * from `download` where type = 'file' and id = ?", array ($file));
$file2 = $file1->rowCount();
$adrfile = $file1->fetch();
if (($file2 == 0) || (!is_file("$adrfile[adres]/$adrfile[name]"))) {
    require_once ("../incfiles/head.php");
    echo "选择文件时出错<br/><a href='?'>返回分类</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$zip = new ZipArchive();
if ($zip->open("$adrfile[adres]/$adrfile[name]") !== true) {
    require_once ("../incfiles/head.php");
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
$obkb = round($sizelist2 / 1024, 2);
$preview = "$savelist";
$preview = explode("|", $preview);
$sizefiles = explode("|", $sizelist);
$selectfile = explode("|", $savelist);
$f = intval($_GET['f']);
$path = $selectfile[$f] ?? '';
$fname = preg_replace('#.*[\\\\/]#', '', $path);
$zdir = preg_replace('#[\\\\/]?[^\\\\/]*$#', '', $path);
$tfl = strtolower(format($fname));
if (download_name_ok($fname, $tfl)) {
    $content = $zip->getFromIndex($f);
    $zip->close();
    $FileName = "$filesroot/arctemp/$fname";
    $fid = @ fopen($FileName, "wb");
    if ($fid) {
        if (flock($fid, LOCK_EX)) {
            fwrite($fid, $content);
            flock($fid, LOCK_UN);
        }
        fclose($fid);
    }
    if (is_file("$filesroot/arctemp/$fname")) {
        header("location: $filesroot/arctemp/" . rawurlencode($fname));
    }
}
else {
    require_once ("../incfiles/head.php");
    echo "不允许下载此文件<br/><a href='?act=zip&amp;file=" . $file . "'>返回压缩包</a><br/>";
}

?>