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
    header('Location: index.php');
    exit;
}
if (csrf_check() && db_query("SELECT COUNT(*) FROM `forum` WHERE `id` = ? AND `type` = 't'", array ($id))->fetchColumn()) {
    if (isset ($_GET['closed']))
        db_query("UPDATE `forum` SET `edit` = '1' WHERE `id` = ?", array ($id));
    else
        db_query("UPDATE `forum` SET `edit` = '0' WHERE `id` = ?", array ($id));
}

header("Location: index.php?id=$id");

?>