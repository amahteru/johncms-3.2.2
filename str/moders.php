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

$textl = '管理团队';
$headmod = "moders";
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

$sw = $adm = $smd = $lmod = $dmod = $fmod = $cmod = $kil = 0;

echo '<div class="phdr"><b>网站管理团队</b></div>';

$req = db_query("SELECT * FROM `users` WHERE `rights` = '9'");
if ($req->rowCount()) {
    echo '<div class="bmenu">超级管理员</div>';
    while ($res = $req->fetch()) {
        echo ($sw % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$sw;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '7'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">管理员</div>';
    while ($res = $req->fetch()) {
        echo ($adm % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$adm;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '6'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">超级版主</div>';
    while ($res = $req->fetch()) {
        echo ($smd % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$smd;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '5'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">文库版主</div>';
    while ($res = $req->fetch()) {
        echo ($lmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$lmod;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '4'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">下载区版主</div>';
    while ($res = $req->fetch()) {
        echo ($dmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$dmod;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '3'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">论坛版主</div>';
    while ($res = $req->fetch()) {
        echo ($fmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$fmod;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '2'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">聊天室版主</div>';
    while ($res = $req->fetch()) {
        echo ($cmod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$cmod;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '1'");
if ($req->rowCount()) {
    $i = 0;
    echo '<div class="bmenu">执法员</div>';
    while ($res = $req->fetch()) {
        echo ($kil % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 1) . '</div>';
        ++$kil;
    }
}
echo '<div class="phdr">总计：' . ($sw + $adm + $smd + $lmod + $dmod + $fmod + $cmod + $kil) . '</div>';
echo '<p><a href="../index.php?act=users">社区成员</a></p>';
require_once ("../incfiles/end.php");

?>