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

require_once ('../incfiles/ban.php');
switch ($mod) {
    case 'amnesty' :
        if ($rights < 9) {
            echo display_error('仅超级管理员可执行大赦操作');
        }
        else {
            echo '<div class="phdr"><b>大赦</b></div>';
            if (isset ($_POST['submit'])) {
                $term = isset ($_POST['term']) && $_POST['term'] == 1 ? 1 : 0;
                if ($term) {
                    db_query("TRUNCATE TABLE `cms_ban_users`");
                    echo '<div class="gmenu"><p>封禁记录表已清空。<br />所有违规历史均已删除</p></div>';
                }
                else {
                    $req = db_query("SELECT * FROM `cms_ban_users` WHERE `ban_time` > ?", array ($realtime));
                    while ($res = $req->fetch()) {
                        $ban_left = $res['ban_time'] - $realtime;
                        if ($ban_left < 2592000) {
                            db_query("UPDATE `cms_ban_users` SET `ban_time`=?, `ban_raz`='--大赦--' WHERE `id` = ?", array ($realtime, $res['id']));
                        }
                    }
                    echo '<div class="gmenu"><p>已解封所有处于生效期封禁的用户（“直至撤销”的封禁除外）</p></div>';
                }
            }
            else {
                echo '<form action="index.php?act=usr_ban&amp;mod=amnesty" method="post"><div class="menu"><p>';
                echo '<input type="radio" name="term" value="0" checked="checked" />&nbsp;全部解封<br />';
                echo '<input type="radio" name="term" value="1" />&nbsp;清空记录';
                echo '</p><p><input type="submit" name="submit" value="执行大赦" />';
                echo '</p></div></form>';
                echo '<div class="phdr"><small>“全部解封”——解除所有正在生效的封禁<br />';
                echo '“清空记录”——解除所有封禁并清除全部违规历史</small></div>';
            }
            echo '<p><a href="index.php?act=usr_ban">封禁管理</a><br /><a href="index.php">管理面板</a></p>';
        }
        break;

    default :
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 违规用户列表</div>';
        echo '<div class="gmenu"><p><span class="gray">排序方式：</span> ';
        if (isset ($_GET['count']))
            echo '<a href="index.php?act=usr_ban">时长</a> | 违规次数</p></div>';
        else
            echo '时长 | <a href="index.php?act=usr_ban&amp;count">违规次数</a></p></div>';
        $sort = isset ($_GET['count']) ? 'bancount' : 'bantime';
        $req = db_query("SELECT `user_id` FROM `cms_ban_users` GROUP BY `user_id`");
        $total = $req->rowCount();
        $req = db_query("SELECT COUNT(`cms_ban_users`.`user_id`) AS `bancount`, MAX(`cms_ban_users`.`ban_time`) AS `bantime`, `users`.*
        FROM `cms_ban_users` LEFT JOIN `users` ON `cms_ban_users`.`user_id` = `users`.`id`
        GROUP BY `user_id`
        ORDER BY `" . $sort . "` DESC
        LIMIT " . $start . ", " . $kmess);
        if ($req->rowCount()) {
            while ($res = $req->fetch()) {
                echo '<div class="' . ($res['bantime'] > $realtime ? 'r' : '') . 'menu">';
                echo show_user($res, 0, 2, ' [' . $res['bancount'] . ']&nbsp;<a href="../str/users_ban.php?id='.$res['id'].'">&gt;&gt;</a>');
                echo '</div>';
            }
        }
        else {
            echo '<div class="menu"><p>列表为空</p></div>';
        }
        echo '<div class="phdr">总计：' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=usr_ban&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php?act=usr_ban" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
        }
        echo '<p>' . ($rights == 9 && $total ? '<a href="index.php?act=usr_ban&amp;mod=amnesty">大赦</a><br />' : '') . '<a href="index.php">管理面板</a></p>';
}

require_once ("../incfiles/end.php");

?>