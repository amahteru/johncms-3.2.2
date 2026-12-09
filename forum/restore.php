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

if ($rights < 7 || !$id) {
    header('Location: ' . $home);
    exit;
}
$req = db_query("SELECT * FROM `forum` WHERE `id` = ? AND (`type` = 't' OR `type` = 'm') LIMIT 1", array ($id));
if ($req->rowCount() && csrf_check()) {
    $res = $req->fetch();
    db_query("UPDATE `forum` SET `close` = '0', `close_who` = ? WHERE `id` = ?", array ($login, $id));
    if ($res['type'] == 't') {
        db_query("UPDATE `cms_forum_files` SET `del` = '0' WHERE `topic` = ? AND `post` IN (SELECT `id` FROM `forum` WHERE `refid` = ? AND `type` = 'm' AND `close` != '1')", array ($id, $id));
        header('Location: index.php?id=' . $id);
    }
    else {
        db_query("UPDATE `cms_forum_files` SET `del` = '0' WHERE `post` = ?", array ($id));
        $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">=" : "<=") . " ?", array ($res['refid'], $id))->fetchColumn() / $kmess);
        header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
    }
    exit;
}
else {
    header('Location: index.php');
    exit;
}

?>