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

if ($rights == 4 || $rights >= 6) {
    if ($_GET['id'] == "") {
        require_once ("../incfiles/head.php");
        echo "Ошибка<br/><a href='index.php?'>К категориям</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval(trim($_GET['id']));
    $typ = db_query("select * from `download` where id=?", array ($id));
    $ms = $typ->fetch();
    if (($ms['type'] ?? null) != "komm") {
        require_once ("../incfiles/head.php");
        echo "Ошибка<br/><a href='index.php?'>К категориям</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    db_query("delete from `download` where `id`=?", array ($id));
    header("location: index.php?act=komm&id=$ms[refid]");
}
else {
    require_once ("../incfiles/head.php");
    echo "Нет доступа!<br/><a href='index.php?'>К категориям</a><br/>";
}

?>