<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                                                                    //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@johncms.com                     //
// Олег Касьянов aka AlkatraZ          alkatraz@johncms.com                   //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 5 || $rights >= 6) {
    if ($_GET['id'] == "" || $_GET['id'] == "0") {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval(trim($_GET['id']));
    $typ = db_query("select * from `lib` where id=?", array ($id));
    $ms = $typ->fetch();
    $rid = $ms['refid'] ?? null;
    if (isset ($_GET['yes']) && csrf_check()) {
        switch ($ms['type'] ?? null) {
            case "komm" :
                db_query("delete from `lib` where `id`=?", array ($id));
                header("location: index.php?act=komm&id=$rid");
                break;
            case "bk" :
                $km = db_query("select `id` from `lib` where type='komm' and refid=?", array ($id));
                while ($km1 = $km->fetch()) {
                    db_query("delete from `lib` where `id`=?", array ($km1['id']));
                }
                db_query("delete from `lib` where `id`=?", array ($id));
                if (is_file('files/' . $id . '.jar'))
                    unlink('files/' . $id . '.jar');
                if (is_file('files/' . $id . '.jad'))
                    unlink('files/' . $id . '.jad');
                header("location: index.php?id=$rid");
                break;
            case "cat" :
                $ct = db_query("select `id` from `lib` where type='cat' and refid=?", array ($id));
                $ct1 = $ct->rowCount();
                if ($ct1 != 0) {
                    echo "请先删除子分类<br/><a href='index.php?id=" . $id . "'>返回</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                $st = db_query("select `id` from `lib` where type='bk' and refid=?", array ($id));
                while ($st1 = $st->fetch()) {
                    $km = db_query("select `id` from `lib` where type='komm' and refid=?", array ($st1['id']));
                    while ($km1 = $km->fetch()) {
                        db_query("delete from `lib` where `id`=?", array ($km1['id']));
                    }

                    db_query("delete from `lib` where `id`=?", array ($st1['id']));
                    if (is_file('files/' . $st1['id'] . '.jar'))
                        unlink('files/' . $st1['id'] . '.jar');
                    if (is_file('files/' . $st1['id'] . '.jad'))
                        unlink('files/' . $st1['id'] . '.jad');
                }
                db_query("delete from `lib` where `id`=?", array ($id));
                header("location: index.php?id=$rid");
                break;
        }
    }
    else {
        switch ($ms['type'] ?? null) {
            case "komm" :
                echo "您确定要删除这条评论吗？<br/><a href='index.php?act=del&amp;id=" . $id . "&amp;yes&amp;token=" . csrf_token() . "'>是</a> | <a href='index.php?act=komm&amp;id=" . $rid .
                "'>否</a><br/>";
                break;
            case "bk" :
                echo "您确定要删除这篇文章吗？<br/><a href='index.php?act=del&amp;id=" . $id . "&amp;yes&amp;token=" . csrf_token() . "'>是</a> | <a href='index.php?id=" . $id .
                "'>否</a><br/><a href='index.php'>返回文库</a><br/>";
                break;
            case "cat" :
                $ct = db_query("select `id` from `lib` where type='cat' and refid=?", array ($id));
                $ct1 = $ct->rowCount();
                if ($ct1 != 0) {
                    echo "请先删除子分类<br/><a href='index.php?id=" . $id . "'>返回</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                echo "您确定要删除此分类吗？<br/><a href='index.php?act=del&amp;id=" . $id . "&amp;yes&amp;token=" . csrf_token() . "'>是</a> | <a href='index.php?id=" . $id .
                "'>否</a><br/><a href='index.php'>返回文库</a><br/>";
                break;
        }
    }
}
else {
    header("location: index.php");
}

?>