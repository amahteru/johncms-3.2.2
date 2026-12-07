<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

require_once ('../incfiles/ban.php');
switch ($mod) {
    case 'amnesty' :
        if ($rights < 9) {
            echo display_error('只有超级管理员才能执行特赦');
        }
        else {
            echo '<div class="phdr"><b>特赦</b></div>';
            if (isset ($_POST['submit'])) {
                $term = isset ($_POST['term']) && $_POST['term'] == 1 ? 1 : 0;
                if ($term) {
                    db_query("TRUNCATE TABLE `cms_ban_users`");
                    echo '<div class="gmenu"><p>封禁记录已清空。<br />已删除全部违规记录</p></div>';
                }
                else {
                    $req = db_query("SELECT * FROM `cms_ban_users` WHERE `ban_time` > ?", array ($realtime));
                    while ($res = $req->fetch()) {
                        $ban_left = $res['ban_time'] - $realtime;
                        if ($ban_left < 2592000) {
                            db_query("UPDATE `cms_ban_users` SET `ban_time`=?, `ban_raz`='--特赦--' WHERE `id` = ?", array ($realtime, $res['id']));
                        }
                    }
                    echo '<div class="gmenu"><p>已解封所有处于封禁中的用户（&quot;直至解除&quot;类型除外）</p></div>';
                }
            }
            else {
                echo '<form action="index.php?act=usr_ban&amp;mod=amnesty" method="post"><div class="menu"><p>';
                echo '<input type="radio" name="term" value="0" checked="checked" />&nbsp;全部解封<br />';
                echo '<input type="radio" name="term" value="1" />&nbsp;清空记录';
                echo '</p><p><input type="submit" name="submit" value="特赦" />';
                echo '</p></div></form>';
                echo '<div class="phdr"><small>&quot;全部解封&quot; - 解除所有生效中的封禁<br />';
                echo '&quot;清空记录&quot; - 解除所有封禁并清空全部违规记录</small></div>';
            }
            echo '<p><a href="index.php?act=usr_ban">封禁管理</a><br /><a href="index.php">管理面板</a></p>';
        }
        break;

    default :
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 违规者列表</div>';
        echo '<div class="gmenu"><p><span class="gray">排序：</span> ';
        if (isset ($_GET['count']))
            echo '<a href="index.php?act=usr_ban">期限</a> | 违规</p></div>';
        else
            echo '期限 | <a href="index.php?act=usr_ban&amp;count">违规</a></p></div>';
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
        echo '<div class="phdr">共计： ' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=usr_ban&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php?act=usr_ban" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
        }
        echo '<p>' . ($rights == 9 && $total ? '<a href="index.php?act=usr_ban&amp;mod=amnesty">特赦</a><br />' : '') . '<a href="index.php">管理面板</a></p>';
}

require_once ("../incfiles/end.php");

?>