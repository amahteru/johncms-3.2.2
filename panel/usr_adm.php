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

defined('_IN_JOHNADM') or die('Error: restricted access');

$sw = $adm = $smd = $mod = 0;

echo '<div class="phdr"><a href="index.php"><b>Админ панель</b></a> | Список должностных лиц</div>';
$req = db_query("SELECT * FROM `users` WHERE `rights` = '9' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">Супервайзоры</div>';
    while ($res = $req->fetch()) {
        echo ($sw % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$sw;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '7' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">Администраторы</div>';
    while ($res = $req->fetch()) {
        echo ($adm % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$adm;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '6' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">Старшие модераторы</div>';
    while ($res = $req->fetch()) {
        echo ($smd % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$smd;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` BETWEEN '1' AND '5' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">Модераторы</div>';
    while ($res = $req->fetch()) {
        echo ($mod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$mod;
    }
}
echo '<div class="phdr">Всего: ' . ($sw + $adm + $smd + $mod) . '</div>';

echo '<p><a href="index.php?act=usr_list">Список пользователей</a><br /><a href="index.php">Админ панель</a></p>';

?>