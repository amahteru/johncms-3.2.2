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

defined('_IN_JOHNADM') or die('禁止直接访问');

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 注册审核</div>';
switch ($mod) {
    case 'approve' :
        if (!csrf_check()) {
            echo display_error('无效的请求', '<a href="index.php?act=usr_reg">返回</a>');
        }
        elseif (db_query("SELECT COUNT(*) FROM `users` WHERE `id` = ?", array ($id))->fetchColumn()) {
            db_query("UPDATE `users` SET `preg` = '1', `regadm` = ? WHERE `id` = ?", array ($login, $id));
            echo '<div class="menu"><p>注册已通过审核<br /><a href="index.php?act=usr_reg">返回</a></p></div>';
        }
        else {
            echo display_error('该用户不存在');
        }
        break;

    default :
        $total = db_query("SELECT COUNT(*) FROM `users` WHERE `preg` = '0'")->fetchColumn();
        if ($total) {
            $req = db_query("SELECT * FROM `users` WHERE `preg` = '0' ORDER BY `id` DESC LIMIT " . $start . "," . $kmess);
            $i = 0;
            while ($res = $req->fetch()) {
                $link = '<a href="index.php?act=usr_reg&amp;mod=approve&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">通过</a>' . ($rights == 9 ? ' | <span class="red"><a href="index.php?act=usr_del&amp;id=' . $res['id'] . '">删除</a></span>' : '');
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                echo show_user($res, 0, 2, ' ID:' . $res['id'], 0, $link);
                echo '</div>';
                ++$i;
            }
        }
        else {
            echo '<div class="menu"><p>暂无待审核的注册申请</p></div>';
        }
        echo '<div class="phdr">总计：' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=usr_reg&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php?act=usr_reg" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
        }
        echo '<p><a href="index.php">管理面板</a></p>';
}

?>