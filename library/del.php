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
        echo "Ошибка<br/><a href='index.php?'>В библиотеку</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval(trim($_GET['id']));
    $typ = db_query("select * from `lib` where id=?", array ($id));
    $ms = $typ->fetch();
    $rid = $ms['refid'] ?? null;
    if (isset ($_GET['yes'])) {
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
                header("location: index.php?id=$rid");
                break;
            case "cat" :
                $ct = db_query("select `id` from `lib` where type='cat' and refid=?", array ($id));
                $ct1 = $ct->rowCount();
                if ($ct1 != 0) {
                    echo "Сначала удалите вложенные категории<br/><a href='index.php?id=" . $id . "'>Назад</a><br/>";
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
                }
                db_query("delete from `lib` where `id`=?", array ($id));
                header("location: index.php?id=$rid");
                break;
        }
    }
    else {
        switch ($ms['type'] ?? null) {
            case "komm" :
                header("location: index.php?act=del&id=$id&yes");
                break;
            case "bk" :
                echo "Вы уверены в удалении статьи?<br/><a href='index.php?act=del&amp;id=" . $id . "&amp;yes'>Да</a> | <a href='index.php?id=" . $id .
                "'>Нет</a><br/><a href='index.php'>В галерею</a><br/>";
                break;
            case "cat" :
                $ct = db_query("select `id` from `lib` where type='cat' and refid=?", array ($id));
                $ct1 = $ct->rowCount();
                if ($ct1 != 0) {
                    echo "Сначала удалите вложенные категории<br/><a href='index.php?id=" . $id . "'>Назад</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                echo "Вы уверены в удалении категории?<br/><a href='index.php?act=del&amp;id=" . $id . "&amp;yes'>Да</a> | <a href='index.php?id=" . $id .
                "'>Нет</a><br/><a href='index.php'>В галерею</a><br/>";
                break;
        }
    }
}
else {
    header("location: index.php");
}

?>