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

$headmod = 'userban';
require_once('../incfiles/core.php');
if (!$user_id) {
    require_once('../incfiles/head.php');
    echo display_error('仅限登录用户访问');
    require_once('../incfiles/end.php');
    exit;
}
if ($id && $id != $user_id) {
    $req = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
    if ($req->rowCount()) {
        $user = $req->fetch();
        $textl = '违规记录：' . $user['name'];
    } else {
        require_once('../incfiles/head.php');
        echo display_error('该用户不存在');
        require_once("../incfiles/end.php");
        exit;
    }
} else {
    $textl = '我的违规记录';
    $user = $datauser;
}

require_once('../incfiles/head.php');
require_once('../incfiles/ban.php');

$ban = isset($_GET['ban']) ? intval($_GET['ban']) : 0;
switch ($act) {
    case 'ban':
        if ($rights < 1 || ($rights < 6 && $user['rights']) || ($rights <= $user['rights'])) {
            echo display_error('您没有权限封禁该用户');
        } elseif ($user['immunity']) {
            echo display_error('该用户拥有免封禁保护，无法封禁');
        } else {
            echo '<div class="phdr"><b>封禁用户</b></div>';
            echo '<div class="rmenu"><p>' . show_user($user, 0, 1) . '</p></div>';
            if (isset($_POST['submit'])) {
                $error = false;
                $term = isset($_POST['term']) ? intval($_POST['term']) : '';
                $timeval = isset($_POST['timeval']) ? intval($_POST['timeval']) : '';
                $time = isset($_POST['time']) ? intval($_POST['time']) : '';
                $reason = !empty($_POST['reason']) ? trim($_POST['reason']) : '';
                $banref = isset($_POST['banref']) ? intval($_POST['banref']) : '';
                if (empty($reason) && empty($banref))
                    $reason = '未注明原因';
                if (empty($term) || empty($timeval) || empty($time) || $timeval < 1)
                    $error = '缺少必要参数';
                if ($rights == 1 && $term != 14 || $rights == 2 && $term != 12 || $rights == 3 && $term != 11 || $rights == 4 && $term != 16 || $rights == 5 && $term != 15)
                    $error = '您无权在非管辖版块执行封禁';
                if (db_query("SELECT COUNT(*) FROM `cms_ban_users` WHERE `user_id` = ? AND `ban_time` > ? AND `ban_type` = ?", array ($id, $realtime, $term))->fetchColumn())
                    $error = '该用户已存在同类型的有效封禁';
                switch ($time) {
                    case 2:
                        if ($timeval > 24)
                            $timeval = 24;
                        $timeval = $timeval * 3600;
                        break;

                    case 3:
                        if ($timeval > 30)
                            $timeval = 30;
                        $timeval = $timeval * 86400;
                        break;

                    case 4:
                        $timeval = 315360000;
                        break;

                    default:
                        if ($timeval > 60)
                            $timeval = 60;
                        $timeval = $timeval * 60;
                }
                if ($datauser['rights'] < 6 && $timeval > 86400)
                    $timeval = 86400;
                if ($datauser['rights'] < 7 && $timeval > 2592000)
                    $timeval = 2592000;
                if (!$error) {
                    db_query("INSERT INTO `cms_ban_users` SET
                    `user_id` = ?,
                    `ban_time` = ?,
                    `ban_while` = ?,
                    `ban_type` = ?,
                    `ban_who` = ?,
                    `ban_reason` = ?", array ($id, $realtime + $timeval, $realtime, $term, $login, $reason)) or die('error');
                    $text = '';
                    if ($set_karma['on']) {
                        $points = $set_karma['karma_points'] * 2;
                        db_query("INSERT INTO `karma_users` SET `user_id` = '0', `name` = '系统', `karma_user` = ?, `points` = ?, `type` = '0', `time` = ?, `text` = ?", array ($id, $points, $realtime, '封禁（' . $ban_term[$term] . '）'));
                        $plm = explode('|', $user['plus_minus']);
                        $karma = $user['karma'] - $points;
                        $plus_minus = $plm[0] . '|' . ($plm[1] + $points);
                        db_query("UPDATE `users` SET `karma`=?, `plus_minus`=? WHERE `id` = ? LIMIT 1", array ($karma, $plus_minus, $id));
                        $text = '，声望扣除 <span class="red">-' . $points . '</span> 分';
                    }
                    echo '<div class="rmenu"><p><h3>用户已被封禁' . $text . '</h3></p></div>';
                } else {
                    echo display_error($error);
                }
            } else {
                echo '<form action="users_ban.php?act=ban&amp;id=' . $user['id'] . '" method="post"><div class="menu"><p><h3>封禁类型</h3>';
                echo '<select name="term" size="1">';
                if ($rights == 2 || $rights >= 6)
                    echo '<option value="12">聊天室</option>';
                if ($rights == 3 || $rights >= 6)
                    echo '<option value="11">论坛</option>';
                if ($rights == 1 || $rights >= 6)
                    echo '<option value="14">相册</option>';
                if ($rights == 5 || $rights >= 6)
                    echo '<option value="15">文库</option>';
                if ($rights >= 6) {
                    echo '<option value="13">留言板</option>';
                    echo '<option value="10">评论</option>';
                    echo '<option value="3">私信（防垃圾信息）</option>';
                    echo '<option value="1" selected="selected">全站封禁</option>';
                }
                echo '</select><br />';
                echo '</p><p><h3>封禁时长</h3>';
                echo '&nbsp;<input type="text" name="timeval" size="2" maxlength="2" value="12"/>&nbsp;时长<br/>';
                echo '&nbsp;<input name="time" type="radio" value="1" />&nbsp;分钟（最多 60）<br />';
                echo '&nbsp;<input name="time" type="radio" value="2" checked="checked" />&nbsp;小时（最多 24）<br />';
                if ($rights >= 6)
                    echo '&nbsp;<input name="time" type="radio" value="3" />&nbsp;天（最多 30）<br />';
                if ($rights >= 7)
                    echo '&nbsp;<input name="time" type="radio" value="4" />&nbsp;<b>永久（直至解除）</b>';
                echo '</p><p><h3>封禁原因</h3>';
                if (isset($_GET['fid'])) {
                    $fid = intval($_GET['fid']);
                    echo '&nbsp;关联违规帖子：<a href="' . $home . '/forum/index.php?act=post&amp;id=' . $fid . '">查看论坛原帖</a><br />';
                    echo '<input type="hidden" value="' . $fid . '" name="banref" />';
                }
                echo '&nbsp;<textarea cols="20" rows="4" name="reason"></textarea>';
                echo '</p><p><input type="submit" value="确认封禁" name="submit" />';
                echo '</p></div></form>';
            }
            echo '<div class="phdr"><a href="anketa.php' . ($id ? '?id=' . $id : '') . '">返回个人资料</a></div>';
        }
        break;

    case 'razban':
        if (!$ban || $user['id'] == $user_id || $rights < 7)
            echo display_error('参数无效');
        else {
            $req = db_query("SELECT * FROM `cms_ban_users` WHERE `id` = ? AND `user_id` = ? LIMIT 1", array ($ban, $user['id']));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $error = false;
                if ($res['ban_time'] < $realtime)
                    $error = '该封禁已失效';
                if (!$error) {
                    echo '<div class="phdr"><b>解除封禁</b></div>';
                    echo '<div class="gmenu"><p>' . show_user($user, 0, 1) . '</p></div>';
                    if (isset($_POST['submit'])) {
                        db_query("UPDATE `cms_ban_users` SET `ban_time` = ? WHERE `id` = ? LIMIT 1", array ($realtime, $ban));
                        echo '<div class="gmenu"><p><h3>已解除该用户封禁</h3></p></div>';
                    } else {
                        echo '<form action="users_ban.php?act=razban&amp;id=' . $user['id'] . '&amp;ban=' . $ban . '" method="POST">';
                        echo '<div class="menu"><p>提前终止当前生效的封禁，同时保留违规历史记录';
                        echo '</p><p><input type="submit" name="submit" value="解除封禁" />';
                        echo '</p></div></form>';
                        echo '<div class="phdr"><a href="users_ban.php?act=details&amp;id=' . $user['id'] . '&amp;ban=' . $ban . '">返回</a></div>';
                    }
                } else {
                    echo display_error($error);
                }
            } else {
                echo display_error('参数无效');
            }
        }
        break;

    case 'delban':
        if (!$ban || $rights < 9)
            echo display_error('参数无效');
        else {
            $req = db_query("SELECT * FROM `cms_ban_users` WHERE `id` = ? AND `user_id` = ? LIMIT 1", array ($ban, $user['id']));
            if ($req->rowCount()) {
                $res = $req->fetch();
                echo '<div class="phdr"><b>删除封禁记录</b></div>';
                echo '<div class="gmenu"><p>' . show_user($user, 0, 1) . '</p></div>';
                if (isset($_POST['submit'])) {
                    db_query("DELETE FROM `karma_users` WHERE `karma_user` = ? AND `user_id` = '0' AND `time` = ? LIMIT 1", array ($user['id'], $res['ban_while']));
                    $points = $set_karma['karma_points'] * 2;
                    $plm = explode('|', $user['plus_minus']);
                    $karma = $user['karma'] + $points;
                    $plus_minus = $plm[0] . '|' . ($plm[1] - $points);
                    db_query("UPDATE `users` SET `karma`=?, `plus_minus`=? WHERE `id` = ? LIMIT 1", array ($karma, $plus_minus, $user['id']));
                    db_query("DELETE FROM `cms_ban_users` WHERE `id` = ? LIMIT 1", array ($ban));
                    echo '<div class="gmenu"><p><h3>封禁记录已删除</h3></p></div>';
                } else {
                    echo '<form action="users_ban.php?act=delban&amp;id=' . $user['id'] . '&amp;ban=' . $ban . '" method="POST">';
                    echo '<div class="menu"><p>将永久删除该封禁及其违规历史记录';
                    echo '</p><p><input type="submit" name="submit" value="删除" />';
                    echo '</p></div></form>';
                    echo '<div class="phdr"><a href="users_ban.php?act=details&amp;id=' . $user['id'] . '&amp;ban=' . $ban . '">返回</a></div>';
                }
            } else {
                echo display_error('参数无效');
            }
        }
        break;

    case 'delhist':
        if ($rights == 9) {
            echo '<div class="phdr"><b>违规历史</b></div>';
            echo '<div class="gmenu"><p>' . show_user($user, 0, 1) . '</p></div>';
            if (isset($_POST['submit'])) {
                db_query("DELETE FROM `cms_ban_users` WHERE `user_id` = ?", array ($user['id']));
                echo '<div class="gmenu"><h3>违规历史已清空</h3></div>';
            } else {
                echo '<form action="users_ban.php?act=delhist&amp;id=' . $user['id'] . '" method="post"><div class="menu"><p>';
                echo '确定要清空该用户的所有违规记录吗？';
                echo '</p><p><input type="submit" value="清空" name="submit" />';
                echo '</p></div></form>';
            }
            $total = db_query("SELECT COUNT(*) FROM `cms_ban_users` WHERE `user_id` = ?", array ($user['id']))->fetchColumn();
            echo '<div class="phdr">违规记录总计：' . $total . '</div>';
            echo '<p>' . ($total ? '<a href="users_ban.php?id=' . $user['id'] . '">违规历史</a><br />' : '') . '<a href="../' . $admp . '/index.php?act=usr_ban">封禁管理面板</a></p>';
        } else {
            echo display_error('仅超级管理员可以清空违规历史');
        }
        break;

    case 'details':
        $req = db_query("SELECT * FROM `cms_ban_users` WHERE `id` = ? AND `user_id` = ? LIMIT 1", array ($ban, $user['id']));
        if ($req->rowCount()) {
            $res = $req->fetch();
            echo '<div class="phdr"><b>违规历史</b></div>';
            if ($user['id'] != $user_id)
                echo '<div class="gmenu"><p>' . show_user($user, 0, ($rights >= 1 && $rights >= $user['rights'] ? 1 : 0)) . '</p></div>';
            echo '<div class="' . ($res['ban_time'] > $realtime ? 'rmenu' : 'menu') . '"><p><h3>封禁详情</h3><ul>';
            if ($rights >= 1)
                echo '<li><span class="gray">执行人：</span> <b>' . $res['ban_who'] . '</b></li>';
            echo '<li><span class="gray">封禁类型：</span> <b>' . $ban_term[$res['ban_type']] . '</b><br />' . $ban_desc[$res['ban_type']] . '</li>';
            echo '<li><span class="gray">封禁时间：</span> ' . date('Y-m-d H:i:s', $res['ban_while']) . '</li>';
            echo '<li><span class="gray">封禁时长：</span> ' . timecount($res['ban_time'] - $res['ban_while']) . '</li>';
            echo '<li><span class="gray">剩余时间：</span> ' . timecount($res['ban_time'] - $realtime) . '</li>';
            echo '</ul></p><p><h3>封禁原因</h3><ul>' . smileys(checkout($res['ban_reason'], 1, 1), 1);
            echo '</ul></p></div>';
            $total = db_query("SELECT COUNT(*) FROM `cms_ban_users` WHERE `user_id` = ?", array ($user['id']))->fetchColumn();
            echo '<div class="phdr">违规记录总计：' . $total . '</div>';
            echo '<p>';
            if ($rights >= 7 && $res['ban_time'] > $realtime)
                echo '<a href="users_ban.php?act=razban&amp;id=' . $user['id'] . '&amp;ban=' . $ban . '">解除封禁</a><br />';
            if ($rights == 9)
                echo '<a href="users_ban.php?act=delban&amp;id=' . $user['id'] . '&amp;ban=' . $ban . '">删除封禁记录</a><br />';
            echo '<a href="users_ban.php?id=' . $res['user_id'] . '">违规历史</a></p>';
        } else {
            echo display_error('参数无效');
        }
        break;

    default:
        echo '<div class="phdr"><b>违规历史</b></div>';
        if ($user['id'] != $user_id)
            echo '<div class="gmenu"><p>' . show_user($user, 0, ($rights >= 6 && $rights >= $user['rights'] ? 1 : 0)) . '</p></div>';
        else
            echo '<div class="gmenu"><p>我的违规记录</p></div>';
        $req = db_query("SELECT * FROM `cms_ban_users` WHERE `user_id`=? ORDER BY `ban_time` DESC", array ($user['id']));
        $total = $req->rowCount();
        if ($total) {
            while ($res = $req->fetch()) {
                echo '<div class="' . ($res['ban_time'] > $realtime ? 'rmenu' : 'menu') . '">';
                echo '<a href="users_ban.php?act=details&amp;id=' . $user['id'] . '&amp;ban=' . $res['id'] . '">' . date("Y-m-d", $res['ban_while']) . '</a> <b>' . $ban_term[$res['ban_type']] . '</b>';
                echo '</div>';
            }
        } else {
            echo '<div class="menu"><p>列表为空</p></div>';
        }
        echo '<div class="phdr">违规记录总计：' . $total . '</div>';
        echo '<p>' . ($rights == 9 && $total ? '<a href="users_ban.php?act=delhist&amp;id=' . $user['id'] . '">清空违规历史</a><br />' : '') . ($rights >= 6 ? '<a href="../' . $admp .
            '/index.php?act=usr_ban">封禁管理面板</a>' : '') . '</p>';
}

require_once('../incfiles/end.php');

?>