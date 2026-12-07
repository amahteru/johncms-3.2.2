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
        echo "Ошибка<br/><a href='index.php'>В галерею</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval($_GET['id']);
    $typ = db_query("select * from `gallery` where id=?", array ($id));
    $ms = $typ->fetch();
    if (isset ($_GET['yes'])) {
        switch ($ms['type']) {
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
                echo "Ошибка<br/><a href='index.php'>В галерею</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
                break;
        }
    }
    else {
        switch ($ms['type']) {
            case "al" :
                echo "Вы уверены в удалении альбома $ms[text]?<br/>";
                break;
            case "rz" :
                echo "Вы уверены в удалении раздела $ms[text]?<br/>";
                break;
            default :
                echo "Ошибка<br/><a href='index.php'>В галерею</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
                break;
        }
        echo "<a href='index.php?act=del&amp;id=" . $id . "&amp;yes'>Да</a> | <a href='index.php?id=" . $id . "'>Нет</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>