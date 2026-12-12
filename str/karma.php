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
// Модуль Кармы от FlySelf 
*/

define('_IN_JOHNCMS', 1);
$headmod = 'karma';
$textl = '用户声望';
require_once('../incfiles/core.php');
require_once('../incfiles/head.php');
if ($set_karma['on'] && $user_id) {
    switch ($act) {
        case 'user':
            if (!$datauser['karma_off'] && empty($ban['1'])) {
                $error = array ();
                $req = db_query("SELECT `ip`, `name`, `karma`, `plus_minus`, `rights` FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
                if (!$req->rowCount() || $id == $user_id)
                    $error[] = '未找到该用户';
                if (!$error) {
                    $res = $req->fetch();
                    if ($res['rights'] && $set_karma['adm'])
                        $error[] = '禁止对管理人员进行声望评价';
                    if ($res['ip'] === $datauser['ip'])
                        $error[] = '禁止刷声望';
                    if ($datauser['total_on_site'] < $set_karma['karma_time'] || $datauser['postforum'] < $set_karma['forum'])
                        $error[] = '仅在线时长不少于 '
                            . ($set_karma['time'] ? ($set_karma['karma_time'] / 3600) . ' 小时' : ($set_karma['karma_time'] / 86400) . ' 天') . '且在论坛发帖满 ' . $set_karma['forum'] . ' 篇的用户可参与评价';
                    $count = db_query("SELECT COUNT(*) FROM `karma_users` WHERE `user_id` = ? AND `karma_user` = ? AND `time` > ?", array ($user_id, $id, $realtime - 86400))->fetchColumn();
                    if ($count)
                        $error[] = '每 24 小时只能对同一用户评价一次';
                    $sum = db_query("SELECT SUM(`points`) FROM `karma_users` WHERE `user_id` = ? AND `time` >= ?", array ($user_id, $datauser['karma_time']))->fetchColumn();
                    if (($set_karma['karma_points'] - $sum) <= 0)
                        $error[] = '今日评价次数已用完，下次重置时间：'
                            . date('Y-m-d H:i:s', ($datauser['karma_time'] + 86400));
                }
                if ($error) {
                    $error[] = '<a href="anketa.php?id=' . $id . '">返回</a>';
                    echo display_error($error);
                } else {
                    if (isset($_POST['submit'])) {
                        $text = trim($_POST['text'] ?? '');
                        $type = intval($_POST['type'] ?? 0) ? 1 : 0;
                        $points = abs(intval($_POST['points'] ?? 0));
                        if (!$points || $points > ($set_karma['karma_points'] - $sum))
                            $points = 1;
                        $text = mb_substr($text, 0, 500);
                        db_query("INSERT INTO `karma_users` SET `user_id` = ?, `name` = ?, `karma_user` = ?, `points` = ?, `type` = ?, `time` = ?, `text` = ?", array ($user_id, $login, $id, $points, $type, $realtime, $text));
                        $plm = explode('|', $res['plus_minus']);
                        if ($type) {
                            $karma = $res['karma'] + $points;
                            $plm[0] = $plm[0] + $points;
                        } else {
                            $karma = $res['karma'] - $points;
                            $plm[1] = $plm[1] + $points;
                        }
                        $plus_minus = $plm[0] . '|' . $plm[1];
                        db_query("UPDATE `users` SET `karma`=?, `plus_minus`=? WHERE `id` = ? LIMIT 1", array ($karma, $plus_minus, $id));
                        echo '<div class="gmenu">评价成功！<br /><a href="anketa.php?id=' . $id . '">继续</a></div>';
                    } else {
                        echo '<div class="phdr"><b>评价 ' . $res['name'] . '</b></div><form action="karma.php?act=user&amp;id=' . $id
                            . '" method="post"><div class="gmenu"><b>评价类型：</b><br />
                            <input name="type" type="radio" value="1" checked="checked"/> 好评<br /><input name="type" type="radio" value="0"/> 差评<br /><b>声望分值：</b><br /><select size="1" name="points">';
                        for ($i = 1; $i < ($set_karma['karma_points'] - $sum + 1); $i++) {
                            echo '<option value="' . $i . '">' . $i . '</option>';
                        }
                        echo
                            '</select><b><br />评语：</b><br /><input name="text" type="text" value=""/><br /><small>最多 500 字符</small><p><input type="submit" name="submit" value="提交评价"/></p></div></form><div class="list2"><a href="anketa.php?id='
                            . $id . '">用户资料</a></div>';
                    }
                }
            } else {
                echo display_error('您被禁止对其他用户进行声望评价<br /><a href="anketa.php?id=' . $id . '">返回</a>');
            }
            break;

        case 'delete':
            if ($rights == 9) {
                $type = isset($_GET['type']) ? abs(intval($_GET['type'])) : NULL;
                $del = isset($_GET['del']) ? intval($_GET['del']) : NULL;
                $req = db_query("SELECT * FROM `karma_users` WHERE `id`=? AND `karma_user` = ? LIMIT 1", array ($del, $id));
                if ($req->rowCount()) {
                    if (isset($_GET['yes']) && csrf_check()) {
                        $res = $req->fetch();
                        $user = db_query("SELECT `karma`, `plus_minus` FROM `users` WHERE `id` = ? LIMIT 1", array ($id))->fetch();
                        $plm = explode('|', $user['plus_minus']);
                        if ($res['type']) {
                            $karma = $user['karma'] - $res['points'];
                            $plus_minus = ($plm[0] - $res['points']) . '|' . $plm[1];
                        } else {
                            $karma = $user['karma'] + $res['points'];
                            $plus_minus = $plm[0] . '|' . ($plm[1] - $res['points']);
                        }
                        db_query("DELETE FROM `karma_users` WHERE `id` = ? LIMIT 1", array ($del));
                        db_query("UPDATE `users` SET `karma`=?, `plus_minus`=? WHERE `id` = ? LIMIT 1", array ($karma, $plus_minus, $id));
                        header('Location: karma.php?id=' . $id . '&type=' . $type);
                    } else {
                        echo '<p>确定要删除这条评价吗？<br/>';
                        echo '<a href="karma.php?act=delete&amp;id=' . $id . '&amp;del='.$del.'&amp;type=' . $type . '&amp;yes&amp;token=' . csrf_token() . '">删除</a> | <a href="karma.php?id=' . $id . '&amp;type=' . $type . '">取消</a></p>';
                    }
                }
            }
            break;

        case 'clean':
            if ($id && $rights == 9) {
                if (isset($_GET['yes']) && csrf_check()) {
                    db_query("DELETE FROM `karma_users` WHERE `karma_user`=?", array ($id));
                    db_query("UPDATE `users` SET `karma`='0', `plus_minus`='0|0' WHERE `id` = ? LIMIT 1", array ($id));
                    header('Location: karma.php?id=' . $id);
                } else {
                    echo '<p>确定要删除该用户的所有声望评价吗？<br/>';
                    echo '<a href="karma.php?act=clean&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">删除</a> | <a href="karma.php?id='
                        . $id . '">取消</a></p>';
                }
            }
            break;

        case 'new':
            echo '<div class="phdr"><b>新评价</b></div>';
            $total = db_query("SELECT COUNT(*) FROM `karma_users` WHERE `karma_user` = ? AND `time` > " . ($realtime - 86400), array ($user_id))->fetchColumn();
            if ($total) {
                $req = db_query("SELECT * FROM `karma_users` WHERE `karma_user`=? AND `time` > " . ($realtime - 86400) . " ORDER BY `time` DESC LIMIT " . $start . ", " . $kmess, array ($user_id));
                $i = 0;
                while ($res = $req->fetch()) {
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                    echo $res['type'] ? '<span class="green">+' . $res['points'] . '</span> ' : '<span class="red">-' . $res['points'] . '</span> ';
                    echo $user_id == $res['user_id'] || !$res['user_id'] ? '<b>' . $res['name'] . '</b>' : '<a href="anketa.php?id=' . $res['user_id'] . '"><b>' . $res['name'] . '</b></a>';
                    echo ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span>';
                    if (!empty($res['text']))
                        echo '<div class="sub">' . checkout($res['text']) . '</div>';
                    echo '</div>';
                    ++$i;
                }
            } else {
                echo '<div class="menu">列表为空</div>';
            }
            echo '<div class="phdr">新评价数：' . $total . '</div>';
            if ($total > $kmess) {
                echo '<p>' . pagenav('karma.php?act=new&amp;', $start, $total, $kmess) . '</p>';
                echo '<p><form action="karma.php" method="get"><input type="hidden" name="act" value="new"/><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
            }
            echo '<div class="list2"><a href="anketa.php?">我的资料</a></div>';
            break;

        default:
            if ($id && $id != $user_id) {
                $req = db_query("SELECT `name`, `karma`, `plus_minus` FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
                if (!$req->rowCount()) {
                    echo display_error('未找到该用户');
                    require_once('../incfiles/end.php');
                    exit;
                }
                $user = $req->fetch();
            } else {
                $user = $datauser;
                $id = $user_id;
            }
            $exp = explode('|', $user['plus_minus']);
            echo '<p>';
            $type = abs(intval($_GET['type'] ?? 0));
            $sql = '';
            switch ($type) {
                case 2:
                    echo '<a href="karma.php?id=' . $id . '&amp;type=0">全部</a> | <a href="karma.php?id=' . $id . '&amp;type=1">好评</a> | 差评';
                    $sql = ' AND `type` = 0';
                    break;

                case 1:
                    echo '<a href="karma.php?id=' . $id . '&amp;type=0">全部</a> | 好评 | <a href="karma.php?id=' . $id . '&amp;type=2">差评</a>';
                    $sql = ' AND `type` = 1';
                    break;

                default:
                    echo '全部 | <a href="karma.php?id=' . $id . '&amp;type=1">好评</a> | <a href="karma.php?id=' . $id . '&amp;type=2">差评</a>';
                    $type = 0;
            }
            echo '</p><div class="phdr"><b>' . $user['name'] . ' 的声望</b> ' . $user['karma'] . ' (<span class="green">'
                . $exp[0] . '</span>/<span class="red">' . $exp[1] . '</span>)</div>';
            $total = db_query("SELECT COUNT(*) FROM `karma_users` WHERE `karma_user`=? " . $sql, array ($id))->fetchColumn();
            if ($total) {
                $req = db_query("SELECT * FROM `karma_users` WHERE `karma_user`=? " . $sql . " ORDER BY `time` DESC LIMIT " . $start . ", " . $kmess, array ($id));
                $i = 0;
                while ($res = $req->fetch()) {
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                    echo $res['type'] ? '<span class="green">+' . $res['points'] . '</span> ' : '<span class="red">-' . $res['points'] . '</span> ';
                    echo $user_id == $res['user_id'] || !$res['user_id'] ? '<b>' . $res['name'] . '</b>' : '<a href="anketa.php?id=' . $res['user_id'] . '"><b>' . $res['name'] . '</b></a>';
                    echo ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span>';
                    if ($rights == 9)
                        echo ' <span class="red"><a href="karma.php?act=delete&amp;id=' . $id . '&amp;del=' . $res['id'] . '&amp;type=' . $type . '">[X]</a></span>';
                    if (!empty($res['text']))
                        echo '<div class="sub">' . checkout($res['text']) . '</div>';
                    echo '</div>';
                    ++$i;
                }
            } else {
                echo '<div class="menu">列表为空</div>';
            }
            echo '<div class="phdr">共 ' . $total . ' 条评价</div>';
            if ($total > $kmess) {
                echo '<p>' . pagenav('karma.php?id=' . $id . '&amp;type=' . $type . '&amp;', $start, $total, $kmess) . '</p>';
                echo '<p><form action="karma.php" method="get"><input type="hidden" name="id" value="' . $id . '"/><input type="hidden" name="type" value="' . $type
                    . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
            }
            if ($rights == 9)
                echo '<div class="func"><a href="karma.php?id=' . $id . '&amp;act=clean">重置声望</a></div>';
            echo '<p><a href="anketa.php?id=' . $id . '">用户资料</a></p>';
    }
}

require_once('../incfiles/end.php');
?>