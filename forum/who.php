<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

$textl = '谁在论坛？';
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
    $req = db_query("SELECT `text` FROM `forum` WHERE `id` = ? AND `type` = 't' LIMIT 1", array ($id));
    if ($req->rowCount()) {
        $res = $req->fetch();
        echo '<div class="phdr"><b>谁在主题中</b> &quot;' . $res['text'] . '&quot;</div>';
        echo '<div class="bmenu">列表 ' . ($do == 'guest' ? '游客' : '已登录用户') . '</div>';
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
            echo '<div class="menu"><p>没有人</p></div>';
        }
    } else {
        header('Location: index.php');
    }
    echo '<div class="phdr">共计： ' . $total . '</div>';
    echo '<p><a href="index.php?id=' . $id . '&amp;act=who' . ($do == 'guest' ? '">显示已登录用户' : '&amp;do=guest">显示游客') . '</a><br /><a href="index.php?id=' . $id . '">返回主题</a></p>';
} else {
    echo '<div class="phdr"><b>谁在论坛</b></div>';
    echo '<div class="bmenu">列表 ' . ($do == 'guest' ? '游客' : '已登录用户') . '</div>';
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
                    $place = '在本列表中';
                    break;

                case 'forumfiles':
                    $place = '<a href="index.php?act=files">在看论坛文件</a>';
                    break;

                case 'forumnew':
                    $place = '<a href="index.php?act=new">在看未读内容</a>';
                    break;

                case 'forumsearch':
                    $place = '<a href="search.php">在搜索论坛</a>';
                    break;

                case 'forumlaw':
                    $place = '<a href="index.php?act=read">在读论坛规则</a>';
                    break;

                case 'forummod':
                    $place = '<a href="index.php?act=moders">在看版主列表</a>';
                    break;

                case 'forumfaq':
                    $place = '<a href="index.php?act=faq">在看 FAQ</a>';
                    break;

                default:
                    $where = explode(",", $res['place']);
                    if ($where[0] == 'forum' && intval($where[1])) {
                        $req_t = db_query("SELECT `type`, `refid`, `text` FROM `forum` WHERE `id` = ? LIMIT 1", array ($where[1]));
                        if ($req_t->rowCount()) {
                            $res_t = $req_t->fetch();
                            $link = '<a href="index.php?id=' . $where[1] . '">' . $res_t['text'] . '</a>';
                            switch ($res_t['type']) {
                                case 'f':
                                    $place = '在分类中 &quot;' . $link . '&quot;';
                                    break;

                                case 'r':
                                    $place = '在版块中 &quot;' . $link . '&quot;';
                                    break;

                                case 't':
                                    $place = (isset($where[2]) ? '在主题中发帖 &quot;' : '在主题中 &quot;') . $link . '&quot;';
                                    break;

                                case 'm':
                                    $req_m = db_query("SELECT `text` FROM `forum` WHERE `id` = ? AND `type` = 't' LIMIT 1", array ($res_t['refid']));
                                    if ($req_m->rowCount()) {
                                        $res_m = $req_m->fetch();
                                        $place = (isset($where[2]) ? '在主题中回复' : '在主题中') . ' &quot;<a href="index.php?id=' . $res_t['refid'] . '">' . $res_m['text'] . '</a>&quot;';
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
        echo '<div class="menu"><p>没有人</p></div>';
    }
    echo '<div class="phdr">共计： ' . $total . '</div>';
    if ($total > 10) {
        echo '<p>' . pagenav('index.php?act=who&amp;' . ($do == 'guest' ? 'do=guest&amp;' : ''), $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php?act=who' . ($do == 'guest' ? '&amp;do=guest' : '') . '" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
    }
    echo '<p><a href="index.php?act=who' . ($do == 'guest' ? '">显示已登录用户' : '&amp;do=guest">显示游客') . '</a><br /><a href="index.php">返回论坛</a></p>';
}

require_once('../incfiles/end.php');

?>