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

if ($user_id && empty($ban['1']) && empty($ban['14'])) {
    if (empty ($_GET['id'])) {
        echo "错误！";
        require_once ("../incfiles/end.php");
        exit;
    }
    $id = intval($_GET['id']);
    $type = db_query("select * from `gallery` where id=?", array ($id));
    $ms = $type->fetch();
    if (($ms['type'] ?? null) != "rz" || $ms['user'] != 1) {
        echo "错误！";
        require_once ("../incfiles/end.php");
        exit;
    }
    if (!csrf_check()) {
        header("location: index.php?id=$id");
        exit;
    }
    $alb = db_query("select `id` from `gallery` where type='al' and refid=? and avtor=? LIMIT 1", array ($id, $login))->fetch();
    if ($alb) {
        header("location: index.php?id=" . $alb['id']);
        exit;
    }
    db_query("insert into `gallery` values(0,?,?,'al',?,?,'','1','','')", array ($id, $realtime, $login, $login));
    $al = $db->lastInsertId();
    header("location: index.php?id=$al");
}
else {
    header("location: index.php");
}

?>