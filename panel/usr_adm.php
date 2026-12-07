<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

$sw = $adm = $smd = $mod = 0;

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 管理人员名单</div>';
$req = db_query("SELECT * FROM `users` WHERE `rights` = '9' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">超级管理员</div>';
    while ($res = $req->fetch()) {
        echo ($sw % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$sw;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '7' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">管理员</div>';
    while ($res = $req->fetch()) {
        echo ($adm % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$adm;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` = '6' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">高级版主</div>';
    while ($res = $req->fetch()) {
        echo ($smd % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$smd;
    }
}
$req = db_query("SELECT * FROM `users` WHERE `rights` BETWEEN '1' AND '5' ORDER BY `name` ASC");
if ($req->rowCount()) {
    echo '<div class="bmenu">版主</div>';
    while ($res = $req->fetch()) {
        echo ($mod % 2) ? '<div class="list2">' : '<div class="list1">';
        echo show_user($res, 0, 2, 0, 0);
        echo '</div>';
        ++$mod;
    }
}
echo '<div class="phdr">共计： ' . ($sw + $adm + $smd + $mod) . '</div>';

echo '<p><a href="index.php?act=usr_list">用户列表</a><br /><a href="index.php">管理面板</a></p>';

?>