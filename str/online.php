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
$headmod = 'online';
$textl = '在线用户';
require_once('../incfiles/core.php');
require_once('../incfiles/head.php');
echo '<div class="phdr"><b>当前在线</b></div>';
echo '<div class="bmenu">' . ($act == 'guest' ? '访客' : '在线会员') . '列表</div>';
$onltime = $realtime - 300;
$total = db_query("SELECT COUNT(*) FROM `" . ($act == 'guest' ? 'cms_guests' : 'users') . "` WHERE `lastdate` > ?", array ($onltime))->fetchColumn();
if ($total) {
    $req = db_query("SELECT * FROM `" . ($act == 'guest' ? 'cms_guests' : 'users') . "` WHERE `lastdate` > ? ORDER BY " . ($act == 'guest' ? "`movings` DESC" : "`name` ASC") . " LIMIT " . $start . "," . $kmess, array ($onltime));
    $i = 0;
    while ($res = $req->fetch()) {
        echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
        $place = '';
        if ($user_id) {
            $where = explode(",", $res['place']);
            switch ($where[0]) {
                case 'forumfiles':
                    $place = '<a href="../forum/index.php?act=files">论坛附件</a>';
                    break;

                case 'forumwho':
                    $place = '<a href="../forum/index.php?act=who">查看论坛在线列表</a>';
                    break;

                case 'anketa':
                    $place = '<a href="anketa.php">个人资料</a>';
                    break;

                case 'settings':
                    $place = '<a href="my_set.php">设置</a>';
                    break;

                case 'users':
                    $place = '<a href="users.php">用户列表</a>';
                    break;

                case 'online':
                    $place = '正在查看在线列表';
                    break;

                case 'privat':
                case 'pradd':
                    $place = '<a href="../index.php?act=cab">私信</a>';
                    break;

                case 'birth':
                    $place = '<a href="brd.php">今日寿星列表</a>';
                    break;

                case 'read':
                    $place = '<a href="../read.php">阅读常见问题</a>';
                    break;

                case 'load':
                    $place = '<a href="../download/index.php">下载区</a>';
                    break;

                case 'gallery':
                    $place = '<a href="../gallery/index.php">相册</a>';
                    break;

                case 'forum':
                case 'forums':
                    $place = '<a href="../forum/index.php">论坛</a>&nbsp;/&nbsp;<a href="../forum/index.php?act=who">&gt;&gt;</a>';
                    break;

                case 'chat':
                    $place = '<a href="../chat/index.php">聊天室</a>';
                    break;

                case 'guest':
                    $place = '<a href="guest.php">留言板</a>';
                    break;

                case 'lib':
                    $place = '<a href="../library/index.php">文库</a>';
                    break;

                case 'mainpage':
                default:
                    $place = '<a href="../index.php">首页</a>';
                    break;
            }
        }
        echo show_user($res, 0, ($rights >= 1 ? 2 : 0),' (' . $res['movings'] . ' - ' . timecount($realtime - $res['sestime']) . ')<br /><img src="../images/info.png" width="16" height="16" align="middle" />&nbsp;' . $place);
        echo '</div>';
        ++$i;
    }
} else {
    echo '<div class="menu"><p>暂无在线人员</p></div>';
}
echo '<div class="phdr">总计：' . $total . '</div>';
if ($total > 10) {
    echo '<p>' . pagenav('online.php?' . ($act == 'guest' ? 'act=guest&amp;' : ''), $start, $total, $kmess) . '</p>';
    echo '<p><form action="online.php" method="get"><input type="text" name="page" size="2"/>' . ($act == 'guest' ? '<input type="hidden" value="guest" name="act" />' : '') .
        '<input type="submit" value="跳转 &gt;&gt;"/></form></p>';
}
if ($user_id)
    echo '<p><a href="online.php' . ($act == 'guest' ? '">查看在线会员' : '?act=guest">查看在线访客') . '</a></p>';
require_once('../incfiles/end.php');

?>