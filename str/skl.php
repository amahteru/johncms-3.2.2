<?php

define('_IN_JOHNCMS', 1);

$textl = '密码';
require_once('../incfiles/core.php');
require_once('../incfiles/head.php');

function passgen($length) {
    $vals = "abcdefghijklmnopqrstuvwxyz0123456789";
    for ($i = 1; $i <= $length; $i++) {
        $result .= $vals[rand(0, strlen($vals) - 1)];
    }
    return $result;
}

switch ($act) {
    case 'sent':
        $nick = isset($_POST['nick']) ? rus_lat(mb_strtolower(check($_POST['nick']))) : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
        $code = isset($_POST['code']) ? trim($_POST['code']) : '';
        $error = false;
        if (!$nick || !$email || !$code)
            $error = '请填写所有字段';
        elseif (!isset($_SESSION['code']) || mb_strlen($code) < 4 || $code != $_SESSION['code'])
            $error = '验证码错误';
        unset($_SESSION['code']);
        if (!$error) {
            $req = db_query("SELECT * FROM `users` WHERE `name_lat` = ? LIMIT 1", array ($nick));
            if ($req->rowCount() == 1) {
                $res = $req->fetch();
                if (empty($res['mail']) || $res['mail'] != $email)
                    $error = 'E-mail 地址填写有误';
                if ($res['rest_time'] > $realtime - 86400)
                    $error = '每 24 小时只能找回一次密码';
            } else {
                $error = '该用户没有注册';
            }
        }
        if (!$error) {
            $subject = '找回密码';
            $mail = "您好，" . $res['name'] . "\r\n您在以下网站申请了找回密码：" . $home . "\r\n";
            $mail .= "要找回密码，请打开以下链接： \n\n$home/str/skl.php?act=set&id=" . $res['id'] . "&code=" . session_id() . "\n\n";
            $mail .= "链接在 1 小时内有效\r\n";
            $mail .= "如果这封邮件是误发给您的，或者您不打算找回密码，请忽略它";
            $adds = "From: <" . $emailadmina . ">\r\n";
            $adds .= "Content-Type: text/plain; charset=\"utf-8\"\r\n";
            if (mail($res['mail'], $subject, $mail, $adds)) {
                db_query("UPDATE `users` SET `rest_code` = ?, `rest_time` = ? WHERE `id` = ?", array (session_id(), $realtime, $res['id']));
                echo '<div class="gmenu"><p>找回密码的说明已发送到您填写的邮箱 E-mail</p></div>';
            } else {
                echo '<div class="rmenu"><p>发送失败 E-mail</p></div>';
            }
        } else {
            echo '<div class="rmenu"><p>错误！<br />' . $error . '<br /><a href="skl.php">返回</a></p></div>';
        }
        break;

    case 'set':
        $code = isset($_GET['code']) ? trim($_GET['code']) : '';
        $error = false;
        if (!$id || !$code)
            $error = '缺少必要数据';
        $req = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
        if ($req->rowCount() == 1) {
            $res = $req->fetch();
            if (empty($res['rest_code']) || empty($res['rest_time']) || $code != $res['rest_code']) {
                $error = '无法找回密码';
            }
            if (!$error && $res['rest_time'] < $realtime - 3600) {
                $error = '找回密码的时限已过';
                db_query("UPDATE `users` SET `rest_code` = '', `rest_time` = '' WHERE `id` = ?", array ($id));
            }
        } else {
            $error = '该用户不存在';
        }
        if (!$error) {
            $pass = passgen(4);
            $subject = '您的新密码';
            $mail = "您好，" . $res['name'] . "\r\n您在以下网站修改了密码：" . $home . "\r\n";
            $mail .= "您的新密码： $pass\r\n";
            $mail .= "登录网站后，您可以把密码改成任何您想要的。";
            $adds = "From: <" . $emailadmina . ">\n";
            $adds .= "Content-Type: text/plain; charset=\"utf-8\"\r\n";
            if (mail($res['mail'], $subject, $mail, $adds)) {
                db_query("UPDATE `users` SET `rest_code` = '', `password` = ? WHERE `id` = ?", array (password_hash($pass, PASSWORD_DEFAULT), $id));
                echo '<div class="phdr">修改密码</div>';
                echo '<div class="gmenu"><p>密码修改成功。<br />新密码已发送到您的邮箱 E-mail</p></div>';
            } else {
                echo '<div class="rmenu"><p>发送失败 E-mail</p></div>';
            }
        } else {
            echo '<div class="rmenu"><p>错误！<br />' . $error . '</p></div>';
        }
        break;

    default:
        echo '<div class="phdr"><b>找回密码</b></div>';
        echo '<div class="menu"><form action="skl.php?act=sent" method="post">';
        echo '<p>您的用户名：<br/><input type="text" name="nick" /><br/>';
        echo '您的 e-mail:<br/><input type="text" name="email" /></p>';
        echo '<p><img src="../captcha.php?r=' . rand(1000, 9999) . '" alt="验证码"/><br />';
        echo '<input type="text" size="4" maxlength="4"  name="code"/>&nbsp;输入验证码</p>';
        echo '<p><input type="submit" value="发送"/></p></form></div>';
        echo '<div class="phdr"><small>密码将发送到 E-mail 您资料中填写的邮箱。<br />注意！如果您的资料中没有填写 E-mail 邮箱，就无法找回密码</small></div>';
        break;
}

require_once('../incfiles/end.php');
?>