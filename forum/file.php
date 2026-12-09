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

$error = false;
if ($id) {
    $req = db_query("SELECT * FROM `cms_forum_files` WHERE `id` = ? LIMIT 1", array ($id));
    if ($req->rowCount() > 0) {
        $res = $req->fetch();
        if ($res['del'] && $rights < 7) {
            $error = '文件不存在';
        }
        elseif (file_exists('./files/' . $res['filename'])) {
            $dlcount = $res['dlcount'] + 1;
            db_query("UPDATE `cms_forum_files` SET  `dlcount` = ? WHERE `id` = ?", array ($dlcount, $id));
            header('location: ./files/' . rawurlencode($res['filename']));
        }
        else {
            $error = '文件不存在';
        }
    }
    else {
        $error = '文件不存在';
    }
    if ($error) {
        require_once ("../incfiles/head.php");
        echo '<p><b>错误！</b><br/>' . $error . '<a href="index.php">返回论坛</a></p>';
        require_once ("../incfiles/end.php");
        exit;
    }
}
else {
    header('location: index.php');
}

?>