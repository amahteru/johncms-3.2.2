<?php

define('_IN_JOHNCMS', 1);

$textl = 'Администрация';
$headmod = "moders";
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

$sw = $adm = $smd = $lmod = $dmod = $fmod = $cmod = $kil = 0;

echo '<div class="phdr"><b>Администрация ресурса</b></div>';

$req = db_query("SELECT * FROM `users` WHERE `rights` = '9'");
if ($req->rowCount()) {
    echo '<div class="bmenu">Супервайзоры</div>';
    while ($res = $req->fetch()) {
        echo ($sw % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$sw;
    }
}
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