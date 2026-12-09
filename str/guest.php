<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                                                                    //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@johncms.com                     //
// Олег Касьянов aka AlkatraZ          alkatraz@johncms.com                   //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

define('_IN_JOHNCMS', 1);

$headmod = 'guest';
$textl = '留言板';
require_once("../incfiles/core.php");
require_once('../incfiles/head.php');

if (isset($_SESSION['ga']) && $rights < 1)
    unset($_SESSION['ga']);

$textl = isset($_SESSION['ga']) ? '管理员俱乐部' : '留言板';

if (!$set['mod_guest'] && $rights < 7) {
    echo '<div class="rmenu"><p>留言板已关闭</p></div>';
    require_once('../incfiles/end.php');
    exit;
}
switch ($act) {
    case 'delpost':
        if ($rights >= 6 && $id) {
            $req = db_query("SELECT `users`.`rights` FROM `guest` LEFT JOIN `users` ON `guest`.`user_id` = `users`.`id` WHERE `guest`.`id` = ? LIMIT 1", array ($id));
            $res = $req->fetch();
            if ($res && $rights >= (int) $res['rights']) {
                if (isset($_GET['yes']) && csrf_check()) {
                    db_query("DELETE FROM `guest` WHERE `id`=? LIMIT 1", array ($id));
                    header("Location: guest.php");
                } else {
                    echo '<p>确定要删除这条留言吗？<br/>';
                    echo '<a href="guest.php?act=delpost&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">删除</a> | <a href="guest.php">取消</a></p>';
                }
            }
        }
        break;

    case 'say':
        $admset = isset($_SESSION['ga']) ? 1 : 0;
        $name = isset($_POST['name']) ? mb_substr(trim($_POST['name']), 0, 20) : '';
        $msg = isset($_POST['msg']) ? mb_substr(trim($_POST['msg']), 0, 5000) : '';
        $code = isset($_POST['code']) ? trim($_POST['code']) : '';
        $from = $user_id ? $login : $name;
        $error = array ();
        $flood = false;
        if (!$user_id && $set['mod_guest'] != 2)
            $error[] = '留言板仅允许注册用户发言';
        elseif (!$user_id && empty($_POST['name']))
            $error[] = '请输入昵称';
        if (empty($_POST['msg']))
            $error[] = '请输入留言内容';
        if (!empty($ban['1']) || !empty($ban['13']))
            $error[] = '您无法在留言板发表留言';
        if (!$user_id && (empty($code) || mb_strlen($code) < 4 || $code != ($_SESSION['code'] ?? '')))
            $error[] = '验证码错误';
        unset($_SESSION['code']);
        if ($user_id) {
            $flood = antiflood();
        } else {
            $req = db_query("SELECT `time` FROM `guest` WHERE `ip` = ? AND `browser` = ? AND `time` > ? ORDER BY `time` DESC LIMIT 1", array ($ipl, $agn, $realtime - 60));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $flood = 60 - ($realtime - $res['time']);
            }
        }
        if ($flood)
            $error = '发言过于频繁<br />请等待 ' . $flood . ' 秒后再试';
        if (!$error) {
            $req = db_query("SELECT * FROM `guest` WHERE `user_id` = ? ORDER BY `time` DESC", array ($user_id));
            $res = $req->fetch();
            if (($res['text'] ?? null) == $msg) {
                header("location: guest.php");
                exit;
            }
        }
        if (!$error) {
            db_query("INSERT INTO `guest` SET
            `adm` = ?,
            `time` = ?,
            `user_id` = ?,
            `name` = ?,
            `text` = ?,
            `ip` = ?,
            `browser` = ?", array ($admset, $realtime, $user_id, $from, $msg, $ipl, $agn));
            if ($user_id) {
                $postguest = $datauser['postguest'] + 1;
                db_query("UPDATE `users` SET `postguest` = ?, `lastpost` = ? WHERE `id` = ?", array ($postguest, $realtime, $user_id));
            }
            header("location: guest.php");
        } else {
            echo display_error($error, '<a href="guest.php">返回</a>');
        }
        break;

    case 'otvet':
        if ($rights >= 6 && $id) {
            if (isset($_POST['submit'])) {
                $otv = mb_substr($_POST['otv'], 0, 5000);
                db_query("UPDATE `guest` SET
                `admin` = ?,
                `otvet` = ?,
                `otime` = ?
                WHERE `id` = ?", array ($login, $otv, $realtime, $id));
                header("location: guest.php");
            } else {
                $ps = db_query("select * from `guest` where id=?", array ($id));
                $ps1 = $ps->fetch();
                if (!empty($ps1['otvet'])) {
                    echo "<br /><b>注意！<br />该留言已有回复。</b><br/><br/>";
                }
                $text = htmlentities($ps1['text'] ?? '', ENT_QUOTES, 'UTF-8');
                $otv = htmlentities($ps1['otvet'] ?? '', ENT_QUOTES, 'UTF-8');
                echo "留言内容：<br /><b>" . checkout($ps1['name'] ?? '') . "：</b> $text&quot;<br/><br/><form action='guest.php?act=otvet&amp;id=" . $id .
                    "' method='post'>回复：<br/><textarea rows='3' name='otv'>$otv</textarea><br/><input type='submit' name='submit' value='确定'/><br/></form><a href='guest.php?'>返回留言板</a><br/>";
            }
        }
        break;

    case 'edit':
        if ($rights >= 6 && $id) {
            $req = db_query("SELECT `guest`.*, `users`.`rights` FROM `guest` LEFT JOIN `users` ON `guest`.`user_id` = `users`.`id` WHERE `guest`.`id` = ? LIMIT 1", array ($id));
            $res = $req->fetch();
            if ($res && $rights >= (int) $res['rights']) {
                if (isset($_POST['submit'])) {
                    $edit_count = $res['edit_count'] + 1;
                    $msg = mb_substr($_POST['msg'] ?? '', 0, 500);
                    db_query("UPDATE `guest` SET
                    `text`=?,
                    `edit_who`=?,
                    `edit_time`=?,
                    `edit_count`=?
                    WHERE `id`=?", array ($msg, $login, $realtime, $edit_count, $id));
                    header("location: guest.php");
                } else {
                    $text = htmlentities($res['text'], ENT_QUOTES, 'UTF-8');
                    echo '<div class="phdr"><b>留言板</b>：编辑留言</div>';
                    echo '<div class="rmenu"><form action="guest.php?act=edit&amp;id=' . $id . '" method="post">
                    <textarea rows="3" name="msg">' . $text .
                        '</textarea><br/>
                    <input type="submit" name="submit" value="发送"/></form></div>';
                    echo '<div class="phdr"><a href="smile.php">表情</a></div>';
                    echo '<p><a href="guest.php">返回</a></p>';
                }
            }
        }
        break;

    case 'clean':
        if ($rights >= 7) {
            if (isset($_POST['submit'])) {
                $adm = isset($_SESSION['ga']) ? 1 : 0;
                $cl = isset($_POST['cl']) ? intval($_POST['cl']) : '';
                switch ($cl) {
                    case '1':
                        db_query("DELETE FROM `guest` WHERE `adm`=? AND `time` < ?", array ($adm, $realtime - 86400));
                        echo '<p>已删除 1 天前的所有留言。</p><p><a href="guest.php">返回</a></p>';
                        break;

                    case '2':
                        db_query("DELETE FROM `guest` WHERE `adm`=?", array ($adm));
                        echo '<p>已删除所有留言。</p><p><a href="guest.php">返回</a></p>';
                        break;
                        default :
                        db_query("DELETE FROM `guest` WHERE `adm`=? AND `time`<=?", array ($adm, $realtime - 604800));
                        echo '<p>已删除留言板中 1 周前的所有留言。</p><p><a href="guest.php">返回留言板</a></p>';
                }
                db_query("OPTIMIZE TABLE `guest`");
            } else {
                echo '<p><b>清理留言</b></p>';
                echo '<u>清理范围：</u>';
                echo '<form id="clean" method="post" action="guest.php?act=clean">';
                echo '<input type="radio" name="cl" value="0" checked="checked" />1 周前<br />';
                echo '<input type="radio" name="cl" value="1" />1 天前<br />';
                echo '<input type="radio" name="cl" value="2" />清空全部<br />';
                echo '<input type="submit" name="submit" value="清理" />';
                echo '</form>';
                echo '<p><a href="guest.php">取消</a></p>';
            }
        }
        break;

    case 'ga':
        if ($rights >= 1) {
            if (($_GET['do'] ?? null) == 'set') {
                $_SESSION['ga'] = 1;
                $textl = '管理员俱乐部';
            } else {
                unset($_SESSION['ga']);
                $textl = '留言板';
            }
        }

    default:
        if (!$set['mod_guest'])
            echo '<p><span class="red"><b>留言板已关闭！</b></span></p>';
        echo '<div class="phdr"><b>留言板</b></div>';
        if (($user_id || $set['mod_guest'] == 2) && empty($ban['1']) && empty($ban['13'])) {
            echo '<div class="gmenu"><form action="guest.php?act=say" method="post">';
            if (!$user_id)
                echo "昵称（最多 25 字）：<br/><input type='text' name='name' maxlength='25'/><br/>";
            echo '留言内容（最多 500 字）：<br/><textarea cols="20" rows="2" name="msg"></textarea><br/>';
            if (!$user_id) {
                echo '<img src="../captcha.php?r=' . rand(1000, 9999) . '" alt="验证码"/><br />';
                echo '<input type="text" size="5" maxlength="5"  name="code"/>&nbsp;请输入验证码<br />';
            }
            echo "<input type='submit' title='点击发送' name='submit' value='发送'/></form></div>";
        } else {
            echo '<div class="rmenu">仅<a href="../login.php">登录</a>用户可发表留言</div>';
        }
        if (isset($_SESSION['ga']) && (empty($login) || $rights >= "1")) {
            $req = db_query("SELECT COUNT(*) FROM `guest` WHERE `adm`='1'");
        } else {
            $req = db_query("SELECT COUNT(*) FROM `guest` WHERE `adm`='0'");
        }
        $colmes = $req->fetchColumn();
        if ($colmes > 0) {
            if (isset($_SESSION['ga']) && (empty($login) || $rights >= "1")) {
                echo '<div class="rmenu"><b>管理员俱乐部</b></div>';
                $req = db_query("SELECT `guest`.*, `guest`.`id` AS `gid`, `users`.`rights`, `users`.`lastdate`, `users`.`sex`, `users`.`status`, `users`.`datereg`, `users`.`id`
                FROM `guest` LEFT JOIN `users` ON `guest`.`user_id` = `users`.`id` WHERE `guest`.`adm`='1' ORDER BY `time` DESC LIMIT " . $start . "," . $kmess);
            } else {
                $req = db_query("SELECT `guest`.*, `guest`.`id` AS `gid`, `users`.`rights`, `users`.`lastdate`, `users`.`sex`, `users`.`status`, `users`.`datereg`, `users`.`id`
                FROM `guest` LEFT JOIN `users` ON `guest`.`user_id` = `users`.`id` WHERE `guest`.`adm`='0' ORDER BY `time` DESC LIMIT " . $start . "," . $kmess);
            }
            $i = 0;
            while ($res = $req->fetch()) {
                $text = '';
                echo $i % 2 ? '<div class="list2">' : '<div class="list1">';
                if (empty($res['id'])) {
                    $req_g = db_query("SELECT `lastdate` FROM `cms_guests` WHERE `session_id` = ? LIMIT 1", array (md5($res['ip'] . $res['browser'])));
                    $res_g = $req_g->fetch();
                    $res['lastdate'] = $res_g ? $res_g['lastdate'] : 0;
                }
                $text = ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span>';
                if ($res['user_id']) {
                    $post = checkout($res['text'], 1, 1);
                    if ($set_user['smileys'])
                        $post = smileys($post, $res['rights'] >= 1 ? 1 : 0);
                } else {
                    $res['name'] = checkout($res['name']);
                    $post = antilink(checkout($res['text'], 0, 2));
                }
                if ($res['edit_count']) {
                    $dizm = date("m-d H:i", $res['edit_time'] + $set_user['sdvig'] * 3600);
                    $post .= '<br /><span class="gray"><small>编辑者：<b>' . $res['edit_who'] . '</b> (' . $dizm . ') <b>[' . $res['edit_count'] . ']</b></small></span>';
                }
                if (!empty($res['otvet'])) {
                    $otvet = checkout($res['otvet'], 1, 1);
                    $vrp1 = $res['otime'] + $set_user['sdvig'] * 3600;
                    $vr1 = date("Y-m-d H:i", $vrp1);
                    if ($set_user['smileys'])
                        $otvet = smileys($otvet, 1);
                    $post .= '<div class="reply"><b>' . $res['admin'] . '</b>: (' . $vr1 . ')<br/>' . $otvet . '</div>';
                }
                $subtext = '<a href="guest.php?act=otvet&amp;id=' . $res['gid'] . '">回复</a>' . ($rights >= 6 && $rights >= $res['rights'] ? ' | <a href="guest.php?act=edit&amp;id=' . $res['gid'] .
                    '">编辑</a> | <a href="guest.php?act=delpost&amp;id=' . $res['gid'] . '">删除</a>' : '');
                echo show_user($res, 1, ($rights >= 6 && $rights >= $res['rights'] ? 1 : 0), $text, $post, ($rights >= 6 ? $subtext : ''));
                echo '</div>';
                ++$i;
            }
            echo '<div class="phdr">共 ' . $colmes . ' 条留言</div>';
            if ($colmes > $kmess) {
                echo '<p>' . pagenav('guest.php?', $start, $colmes, $kmess) . '</p>';
                echo '<p><form action="guest.php" method="get"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
            }
            echo '<p><div class="func">';
            if ($rights >= 7)
                echo '<a href="guest.php?act=clean">清理历史记录</a><br />';
            echo '</div></p>';
        } else {
            echo '<p>留言板暂无留言。</p>';
        }
        if ($rights >= 1)
            echo (isset($_SESSION['ga']) ? '<p><a href="guest.php?act=ga"><b>留言板 &gt;&gt;</b></a></p>' : '<p><a href="guest.php?act=ga&amp;do=set"><b>管理员俱乐部 &gt;&gt;</b></a></p>');
        break;
}

require_once('../incfiles/end.php');
?>