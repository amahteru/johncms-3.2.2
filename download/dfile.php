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

require_once ("../incfiles/head.php");
if ($rights == 4 || $rights >= 6) {
    if ($_GET['file'] == "") {
        echo "未选择文件<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $file = intval(trim($_GET['file']));
    $file1 = db_query("select * from `download` where type = 'file' and id = ?", array ($file));
    $file2 = $file1->rowCount();
    $adrfile = $file1->fetch();
    if (($file2 == 0) || (!is_file("$adrfile[adres]/$adrfile[name]")) || !csrf_check()) {
        echo "选择文件时出错<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $refd = db_query("select * from `download` where type = 'cat' and id = ?", array ($adrfile['refid']));
    $refd1 = $refd->fetch();
    unlink("$adrfile[adres]/$adrfile[name]");
    if ($adrfile['screen'] !== '' && is_file($screenroot . '/' . basename($adrfile['screen'])))
        unlink($screenroot . '/' . basename($adrfile['screen']));
    db_query("DELETE FROM `download` WHERE `type` = 'komm' AND `refid` = ?", array ($adrfile['id']));
    db_query("delete from `download` where id=? LIMIT 1", array ($adrfile['id']));
    echo "文件已删除<br/>";
}
else {
    echo "无权访问！";
}
echo "&#187;<a href='?cat=" . ($refd1['id'] ?? 0) . "'>返回文件夹</a><br/>";

?>