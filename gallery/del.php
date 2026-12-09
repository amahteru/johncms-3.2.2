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
    if (isset ($_GET['yes']) && csrf_check()) {
        switch ($ms['type'] ?? null) {
            case "al" :
                $ft = db_query("select * from `gallery` where `type`='ft' and `refid`=?", array ($id));
                while ($ft1 = $ft->fetch()) {
                    $km = db_query("select * from `gallery` where type='km' and refid=?", array ($ft1['id']));
                    while ($km1 = $km->fetch()) {
                        db_query("delete from `gallery` where `id`=?", array ($km1['id']));
                    }
                    unlink("foto/$ft1[name]");
                    db_query("delete from `gallery` where `id`=?", array ($ft1['id']));
                }
                db_query("delete from `gallery` where `id`=?", array ($id));
                header("location: index.php?id=$ms[refid]");
                break;
            case "rz" :
                $al = db_query("select * from `gallery` where type='al' and refid=?", array ($id));
                while ($al1 = $al->fetch()) {
                    $ft = db_query("select * from `gallery` where type='ft' and refid=?", array ($al1['id']));
                    while ($ft1 = $ft->fetch()) {
                        $km = db_query("select * from `gallery` where type='km' and refid=?", array ($ft1['id']));
                        while ($km1 = $km->fetch()) {
                            db_query("delete from `gallery` where `id`=?", array ($km1['id']));
                        }
                        unlink("foto/$ft1[name]");
                        db_query("delete from `gallery` where `id`=?", array ($ft1['id']));
                    }
                    db_query("delete from `gallery` where `id`=?", array ($al1['id']));
                }
                db_query("delete from `gallery` where `id`=?", array ($id));
                header("location: index.php");
                break;
            default :
                echo "错误<br/><a href='index.php'>返回相册</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
                break;
        }
    }
    else {
        switch ($ms['type'] ?? null) {
            case "al" :
                echo "确定要删除相册集 $ms[text] 吗？<br/>";
                break;
            case "rz" :
                echo "确定要删除分类 $ms[text] 吗？<br/>";
                break;
            default :
                echo "错误<br/><a href='index.php'>返回相册</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
                break;
        }
        echo "<a href='index.php?act=del&amp;id=" . $id . "&amp;yes&amp;token=" . csrf_token() . "'>是</a> | <a href='index.php?id=" . $id . "'>否</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>