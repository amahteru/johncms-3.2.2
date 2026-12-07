<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 注册审核</div>';
switch ($mod) {
    case 'approve' :
        if (db_query("SELECT COUNT(*) FROM `users` WHERE `id` = ?", array ($id))->fetchColumn()) {
            db_query("UPDATE `users` SET `preg` = '1', `regadm` = ? WHERE `id` = ?", array ($login, $id));
            echo '<div class="menu"><p>注册已审核通过<br /><a href="index.php?act=usr_reg">返回</a></p></div>';
        }
        else {
            echo display_error('该用户不存在');
        }
        break;

    default :
        $total = db_query("SELECT COUNT(*) FROM `users` WHERE `preg` = '0'")->fetchColumn();
        if ($total) {
            $req = db_query("SELECT * FROM `users` WHERE `preg` = '0' ORDER BY `id` DESC LIMIT " . $start . "," . $kmess);
            while ($res = $req->fetch()) {
                $link = '<a href="index.php?act=usr_reg&amp;mod=approve&amp;id=' . $res['id'] . '">通过</a> | <span class="red"><a href="index.php?act=usr_del&amp;id=' . $res['id'] . '">删除</a></span>';
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                echo show_user($res, 0, 2, ' ID:' . $res['id'], 0, $link);
                echo '</div>';
                ++$i;
            }
        }
        else {
            echo '<div class="menu"><p>没有待审核的注册</p></div>';
        }
        echo '<div class="phdr">共计： ' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=usr_reg&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php?act=usr_reg" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
        }
        echo '<p><a href="index.php">管理面板</a></p>';
}

?>