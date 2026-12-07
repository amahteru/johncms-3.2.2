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

define('_IN_JOHNCMS', 1);

$textl = 'Администрация';
$headmod = "moders";
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

$sw = $adm = $smd = $lmod = $dmod = $fmod = $cmod = $kil = 0;

echo '<div class="phdr"><b>Администрация ресурса</b></div>';

// Супервайзоры
$req = db_query("SELECT * FROM `users` WHERE `rights` = '9'");
if ($req->rowCount()) {
    echo '<div class="bmenu">Супервайзоры</div>';
    while ($res = $req->fetch()) {
        echo ($sw % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$sw;
    }
}
// Администраторы
$req = db_query("SELECT * FROM `users` WHERE `rights` = '7'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">Администраторы</div>';
    while ($res = $req->fetch()) {
        echo ($adm % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$adm;
    }
}
// Старшие Модераторы
$req = db_query("SELECT * FROM `users` WHERE `rights` = '6'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">Старшие Модераторы</div>';
    while ($res = $req->fetch()) {
        echo ($smd % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$smd;
    }
}
// Модераторы Библиотеки
$req = db_query("SELECT * FROM `users` WHERE `rights` = '5'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">Модераторы Библиотеки</div>';
    while ($res = $req->fetch()) {
        echo ($lmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$lmod;
    }
}
// Модераторы Загрузок
$req = db_query("SELECT * FROM `users` WHERE `rights` = '4'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">Модераторы Загрузок</div>';
    while ($res = $req->fetch()) {
        echo ($dmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$dmod;
    }
}
// Модераторы Форума
$req = db_query("SELECT * FROM `users` WHERE `rights` = '3'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">Модераторы Форума</div>';
    while ($res = $req->fetch()) {
        echo ($fmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$fmod;
    }
}
// Модераторы Чата
$req = db_query("SELECT * FROM `users` WHERE `rights` = '2'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">Модераторы Чата</div>';
    while ($res = $req->fetch()) {
        echo ($cmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$cmod;
    }
}
// Киллеры
$req = db_query("SELECT * FROM `users` WHERE `rights` = '1'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">Киллеры</div>';
    while ($res = $req->fetch()) {
        echo ($kil % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$kil;
    }
}
echo '<div class="phdr">Всего: ' . ($sw + $adm + $smd + $lmod + $dmod + $fmod + $cmod + $kil) . '</div>';
echo '<p><a href="../index.php?act=users">Актив сайта</a></p>';
require_once ("../incfiles/end.php");

?>