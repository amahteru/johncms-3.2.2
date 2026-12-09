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

if ($rights >= 6) {
    if ($_GET['id'] == "") {
        echo "错误<br/><a href='index.php'>返回相册</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval($_GET['id']);
    $typ = db_query("select * from `gallery` where id=?", array ($id));
    $ms = $typ->fetch();
    if (($ms['type'] ?? null) != "ft") {
        echo "错误<br/><a href='index.php'>返回相册</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if (isset ($_GET['yes']) && csrf_check()) {
        $km = db_query("select * from `gallery` where type='km' and refid=?", array ($id));
        while ($km1 = $km->fetch()) {
            db_query("delete from `gallery` where `id`=?", array ($km1['id']));
        }
        unlink("foto/$ms[name]");
        db_query("delete from `gallery` where `id`=?", array ($id));
        header("location: index.php?id=$ms[refid]");
    }
    else {
        echo "确定要删除吗？<br/>";
        echo "<a href='index.php?act=delf&amp;id=" . $id . "&amp;yes&amp;token=" . csrf_token() . "'>是</a> | <a href='index.php?id=" . $ms['refid'] . "'>否</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>