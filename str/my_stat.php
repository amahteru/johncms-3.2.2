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

$headmod = 'mystat';
$textl = '个人统计';
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

if (!$user_id) {
    header('Location: ../index.php');
    exit;
}

$user = $id ? $id : $user_id;
$req_u = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($user));
if ($req_u->rowCount()) {
    $res_u = $req_u->fetch();
    switch ($act) {
        case 'go' :
            $do
                = isset ($_GET['do']) ? trim($_GET['do']) : '';
            $doid = isset ($_GET['doid']) ? abs(intval($_GET['doid'])) : '';
            switch ($do) {
                    case 'f' :
                        $set_forum = empty($datauser['set_forum']) ? array() : (@unserialize($datauser['set_forum']) ?: array());
                        $req = db_query("SELECT * FROM `forum` WHERE `id` = ? AND `type` = 'm' LIMIT 1", array ($doid));
                        if ($req->rowCount()) {
                            $res = $req->fetch();
                            $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . (!empty($set_forum['upfp']) ? ">=" : "<=") . " ?", array ($res['refid'], $doid))->fetchColumn() / $kmess);
                            header('Location: ../forum/index.php?id=' . $res['refid'] . '&page=' . $page);
                        }
                        else {
                            header('Location: ../forum/index.php');
                        }
                        break;
                    default :
                    header('Location: ../index.php');
            }
            break;

        case 'forum' :
            echo '<p>论坛 | <a href="my_stat.php?act=guest' . ($id ? '&amp;id=' . $id : '') . '">留言板</a></p>';
            echo '<div class="phdr"><b>论坛最近动态</b></div>';
            if ($id)
                echo '<div class="gmenu">用户：<a href="anketa.php?id=' . $id . '">' . $res_u['name'] . '</a></div>';
            $req = db_query("SELECT `refid`, MAX(time) FROM `forum` WHERE `user_id` = ? AND `type` = 'm'" . ($rights >= 7 ? '' : " AND `close` != '1'") . " GROUP BY `refid` ORDER BY `time` DESC LIMIT 10", array ($user));
            if ($req->rowCount()) {
                while ($res = $req->fetch()) {
                    $arrid = $res['MAX(time)'];
                    $arr[$arrid] = $res['refid'];
                }
                krsort($arr);
                $i = 0;
                foreach ($arr as $key => $val) {
                    $req_t = db_query("SELECT * FROM `forum` WHERE `id` = ? AND `type` = 't'" . ($rights >= 7 ? '' : " AND `close` != '1'") . " LIMIT 1", array ($val));
                    $res_t = $req_t->fetch();
                    $req_m = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `user_id` = ? AND `type` = 'm'" . ($rights >= 7 ? '' : " AND `close` != '1'") . " ORDER BY `id` DESC LIMIT 1", array ($val, $user));
                    $res_m = $req_m->fetch();
                    if (!$res_t || !$res_m)
                        continue;
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                    echo '<span class="gray">(' . date("Y-m-d H:i", $res_m['time'] + $set_user['sdvig'] * 3600) . ')</span>';
                    echo ' <a href="my_stat.php?act=go&amp;do=f&amp;doid=' . $res_m['id'] . '">' . $res_t['text'] . '</a>';
                    $text = mb_substr($res_m['text'], 0, 500);
                    $text = preg_replace('#\[c\](.*?)\[/c\]#si', '', $text);
                    $text = checkout($text, 1, 1);
                    echo '<div class="sub">' . $text . '</div>';
                    echo '</div>';
                    ++$i;
                }
            }
            else {
                echo '<div class="menu"><p>列表为空</p></div>';
            }
            echo '<div class="phdr"><a href="../forum/index.php">返回论坛</a></div>';
            break;

        case 'guest' :
            echo '<p><a href="my_stat.php?act=forum' . ($id ? '&amp;id=' . $id : '') . '">论坛</a> | 留言板</p>';
            echo '<div class="phdr"><b>留言板最近动态</b></div>';
            if ($id)
                echo '<div class="gmenu">用户：<a href="anketa.php?id=' . $id . '">' . $res_u['name'] . '</a></div>';
            $req = db_query("SELECT * FROM `guest` WHERE `user_id` = ? AND `adm` = '0' ORDER BY `id` DESC LIMIT 10", array ($user));
            if ($req->rowCount()) {
                $i = 0;
                while ($res = $req->fetch()) {
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                    echo ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span>';
                    $text = checkout($res['text'], 1, 1);
                    echo '<div class="sub">' . $text . '</div>';
                    echo '</div>';
                    ++$i;
                }
            }
            else {
                echo '<div class="menu"><p>列表为空</p></div>';
            }
            echo '<div class="phdr"><a href="guest.php">返回留言板</a></div>';
            break;

        default :
            echo '<div class="phdr"><b>' . ($id ? '' : '我的') . '活跃统计</b></div>';
            if ($id)
                echo '<div class="gmenu">用户：<a href="anketa.php?id=' . $id . '">' . $res_u['name'] . '</a></div>';
            echo '<div class="menu"><p><h3><img src="../images/rate.gif" width="16" height="16" class="left" />&nbsp;站内活跃数据</h3><ul>';
            echo '<li>论坛发帖数：' . $res_u['postforum'] . '</li>';
            echo '<li>留言板留言数：' . $res_u['postguest'] . '</li>';
            echo '<li>聊天室消息数：' . $res_u['postchat'] . '</li>';
            echo '<li>竞猜回答数：' . $res_u['otvetov'] . '</li>';
            echo '<li>游戏积分余额：' . $res_u['balans'] . '</li>';
            echo '<li>评论数：' . $res_u['komm'] . '</li>';
            echo '</ul></p></div>';
            if ($total = db_query("SELECT COUNT(*) FROM `cms_ban_users` WHERE `user_id` = ?", array ($user))->fetchColumn())
                echo '<div class="rmenu">违规记录：<a href="users_ban.php?id=' . $user . '">' . $total . '</a></div>';
            echo '<div class="phdr"><a href="my_stat.php?act=forum' . ($id ? '&amp;id=' . $id : '') . '">最近发言</a></div>';
    }
}
else {
    echo display_error('该用户不存在');
}
echo '<p><a href="users_top.php">活跃排行榜 Top 10</a><br /><a href="../index.php?act=cab">个人中心</a></p>';

require_once ('../incfiles/end.php');

?>