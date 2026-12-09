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

defined('_IN_JOHNCMS') or die('Error: restricted access');

$textl = '论坛在线用户';
$headmod = $id ? 'forum,' . $id : 'forumwho';
require_once('../incfiles/head.php');
$onltime = $realtime - 300;
if (!$user_id) {
    header('Location: index.php');
    exit;
}

forum_new(1);

$do = isset($_GET['do']) ? $_GET['do'] : '';
if ($id) {
    $req = db_query("SELECT `text` FROM `forum` WHERE `id` = ? AND `type` = 't'" . ($rights >= 7 ? "" : " AND `close` != '1'") . " LIMIT 1", array ($id));
    if ($req->rowCount()) {
        $res = $req->fetch();
        echo '<div class="phdr"><b>正在浏览主题</b>“' . $res['text'] . '”的用户</div>';
        echo '<div class="bmenu">' . ($do == 'guest' ? '游客' : '已登录用户') . '列表</div>';
        $total = db_query("SELECT COUNT(*) FROM `" . ($do == 'guest' ? 'cms_guests' : 'users') . "` WHERE `lastdate` > " . $onltime . " AND `place` = ?", array ('forum,' . $id))->fetchColumn();
        if ($total) {
            $req =
                db_query("SELECT * FROM `" . ($do == 'guest' ? 'cms_guests' : 'users') . "` WHERE `lastdate` > " . $onltime . " AND `place` = ? ORDER BY " . ($do == 'guest' ? "`movings` DESC" : "`name` ASC") . " LIMIT " . $start . ", " . $kmess, array ('forum,' . $id));
            $i = 0;
            while ($res = $req->fetch()) {
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                $set_user['avatar'] = 0;
                echo show_user($res, 0, ($act == 'guest' || ($rights >= 1 && $rights >= ($res['rights'] ?? null)) ? 1 : 0));
                echo '</div>';
                ++$i;
            }
        } else {
            echo '<div class="menu"><p>暂无在线人员</p></div>';
        }
    } else {
        header('Location: index.php');
        exit;
    }
    echo '<div class="phdr">共计：' . $total . '</div>';
    echo '<p><a href="index.php?id=' . $id . '&amp;act=who' . ($do == 'guest' ? '">显示已登录用户' : '&amp;do=guest">显示游客') . '</a><br /><a href="index.php?id=' . $id . '">返回主题</a></p>';
} else {
    echo '<div class="phdr"><b>论坛在线用户</b></div>';
    echo '<div class="bmenu">' . ($do == 'guest' ? '游客' : '已登录用户') . '列表</div>';
    $total = db_query("SELECT COUNT(*) FROM `" . ($do == 'guest' ? "cms_guests" : "users") . "` WHERE `lastdate` > " . $onltime . " AND `place` LIKE 'forum%'")->fetchColumn();
    if ($total) {
        $req = db_query("SELECT * FROM `" . ($do == 'guest' ? "cms_guests" : "users") . "` WHERE `lastdate` > " . $onltime . " AND `place` LIKE 'forum%' ORDER BY " . ($do == 'guest' ? "`movings` DESC" : "`name` ASC") . " LIMIT " . $start . ", " . $kmess);
        $i = 0;
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            $place = '';
            switch ($res['place']) {
                case 'forum':
                    $place = '<a href="index.php">在论坛首页</a>';
                    break;

                case 'forumwho':
                    $place = '正在查看在线列表';
                    break;

                case 'forumfiles':
                    $place = '<a href="index.php?act=files">正在浏览论坛文件</a>';
                    break;

                case 'forumnew':
                    $place = '<a href="index.php?act=new">正在查看未读主题</a>';
                    break;

                case 'forumsearch':
                    $place = '<a href="search.php">正在搜索论坛</a>';
                    break;

                case 'forumlaw':
                    $place = '<a href="index.php?act=read">正在阅读论坛规则</a>';
                    break;

                case 'forummod':
                    $place = '<a href="index.php?act=moders">正在查看版主列表</a>';
                    break;

                case 'forumfaq':
                    $place = '<a href="index.php?act=faq">正在查看 FAQ</a>';
                    break;

                default:
                    $where = explode(",", $res['place']);
                    if ($where[0] == 'forum' && intval($where[1])) {
                        $req_t = db_query("SELECT `type`, `refid`, `text` FROM `forum` WHERE `id` = ?" . ($rights >= 7 ? "" : " AND `close` != '1'") . " LIMIT 1", array ($where[1]));
                        if ($req_t->rowCount()) {
                            $res_t = $req_t->fetch();
                            $link = '<a href="index.php?id=' . $where[1] . '">' . $res_t['text'] . '</a>';
                            switch ($res_t['type']) {
                                case 'f':
                                    $place = '在分类“' . $link . '”';
                                    break;

                                case 'r':
                                    $place = '在板块“' . $link . '”';
                                    break;

                                case 't':
                                    $place = (isset($where[2]) ? '正在回复主题“' : '在主题“') . $link . '”';
                                    break;

                                case 'm':
                                    $req_m = db_query("SELECT `text` FROM `forum` WHERE `id` = ? AND `type` = 't'" . ($rights >= 7 ? "" : " AND `close` != '1'") . " LIMIT 1", array ($res_t['refid']));
                                    if ($req_m->rowCount()) {
                                        $res_m = $req_m->fetch();
                                        $place = (isset($where[2]) ? '正在回复主题' : '在主题') . '“<a href="index.php?id=' . $res_t['refid'] . '">' . $res_m['text'] . '</a>”';
                                    }
                                    break;
                            }
                        }
                    }
            }
            echo show_user($res, 0, ($act == 'guest' || ($rights >= 1 && $rights >= ($res['rights'] ?? null)) ? 1 : 0), '<br /><img src="../images/info.png" width="16" height="16" align="middle" />&nbsp;' . $place);
            echo '</div>';
            ++$i;
        }
    } else {
        echo '<div class="menu"><p>暂无在线人员</p></div>';
    }
    echo '<div class="phdr">共计：' . $total . '</div>';
    if ($total > 10) {
        echo '<p>' . pagenav('index.php?act=who&amp;' . ($do == 'guest' ? 'do=guest&amp;' : ''), $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php?act=who' . ($do == 'guest' ? '&amp;do=guest' : '') . '" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
    }
    echo '<p><a href="index.php?act=who' . ($do == 'guest' ? '">显示已登录用户' : '&amp;do=guest">显示游客') . '</a><br /><a href="index.php">返回论坛</a></p>';
}

require_once('../incfiles/end.php');

?>