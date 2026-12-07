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

if (($rights != 3 && $rights < 6) || !$id) {
    header('Location: ' . $home);
    exit;
}
$req = db_query("SELECT * FROM `forum` WHERE `id` = ? AND (`type` = 't' OR `type` = 'm') LIMIT 1", array ($id));
if ($req->rowCount()) {
    $res = $req->fetch();
    db_query("UPDATE `forum` SET `close` = '0', `close_who` = ? WHERE `id` = ?", array ($login, $id));
    if ($res['type'] == 't') {
        header('Location: index.php?id=' . $id);
    }
    else {
        $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">=" : "<=") . " ?", array ($res['refid'], $id))->fetchColumn() / $kmess);
        header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
    }
}
else {
    header('Location: index.php');
}

?>