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

$textl = '找回密码';
require_once('../incfiles/core.php');
require_once('../incfiles/head.php');

function mail_headers($from) {
    return "From: <" . $from . ">\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=\"utf-8\"\r\nContent-Transfer-Encoding: 8bit";
}

function passgen($length) {
    $vals = "abcdefghijklmnopqrstuvwxyz0123456789";
    $result = '';
    for ($i = 1; $i <= $length; $i++) {
        $result .= $vals[random_int(0, strlen($vals) - 1)];
    }
    return $result;
}

switch ($act) {
    case 'sent':
        $nick = isset($_POST['nick']) ? rus_lat(mb_strtolower(check($_POST['nick']))) : '';
        $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : '';
        $code = isset($_POST['code']) ? trim($_POST['code']) : '';
        $error = false;
        if (!$nick || !$email || !$code)
            $error = '请填写所有必填项';
        elseif (!isset($_SESSION['code']) || mb_strlen($code) < 4 || $code != $_SESSION['code'])
            $error = '验证码错误';
        unset($_SESSION['code']);
        if (!$error) {
            $req = db_query("SELECT * FROM `users` WHERE `name_lat` = ? LIMIT 1", array ($nick));
            if ($req->rowCount() == 1) {
                $res = $req->fetch();
                if (empty($res['mail']) || $res['mail'] != $email)
                    $error = '电子邮箱地址不正确';
                if ($res['rest_time'] > $realtime - 86400)
                    $error = '每 24 小时最多只能申请一次密码找回';
            } else {
                $error = '该用户尚未注册';
            }
        }
        if (!$error) {
            $rest_code = bin2hex(random_bytes(16));
            $subject = '找回密码';
            $mail = "您好，" . $res['name'] . "\r\n您在网站 " . $home . " 发起了找回密码申请\r\n";
            $mail .= "要重置密码，请点击以下链接：\n\n$home/str/skl.php?act=set&id=" . $res['id'] . "&code=" . $rest_code . "\n\n";
            $mail .= "该链接在 1 小时内有效\r\n";
            $mail .= "如果这封邮件是误发给您的，或您并不打算找回密码，请直接忽略此邮件";
            if (mail($res['mail'], mb_encode_mimeheader($subject, 'UTF-8', 'B'), $mail, mail_headers($emailadmina))) {
                db_query("UPDATE `users` SET `rest_code` = ?, `rest_time` = ? WHERE `id` = ?", array ($rest_code, $realtime, $res['id']));
                echo '<div class="gmenu"><p>找回密码的说明已发送到您填写的邮箱</p></div>';
            } else {
                echo '<div class="rmenu"><p>邮件发送失败</p></div>';
            }
        } else {
            echo '<div class="rmenu"><p>错误！<br />' . $error . '<br /><a href="skl.php">返回</a></p></div>';
        }
        break;

    case 'set':
        $code = isset($_GET['code']) ? trim($_GET['code']) : '';
        $error = false;
        if (!$id || !$code)
            $error = '缺少必要参数';
        $req = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
        if ($req->rowCount() == 1) {
            $res = $req->fetch();
            if (empty($res['rest_code']) || empty($res['rest_time']) || !hash_equals($res['rest_code'], $code)) {
                $error = '无法完成密码找回';
            }
            if (!$error && $res['rest_time'] < $realtime - 3600) {
                $error = '密码找回链接已过期';
                db_query("UPDATE `users` SET `rest_code` = '', `rest_time` = '' WHERE `id` = ?", array ($id));
            }
        } else {
            $error = '该用户不存在';
        }
        if (!$error) {
            $pass = passgen(10);
            $subject = '您的新密码';
            $mail = "您好，" . $res['name'] . "\r\n您在网站 " . $home . " 的密码已重置\r\n";
            $mail .= "您的新密码：$pass\r\n";
            $mail .= "登录后，您可以随时将其修改为其他密码。";
            if (mail($res['mail'], mb_encode_mimeheader($subject, 'UTF-8', 'B'), $mail, mail_headers($emailadmina))) {
                db_query("UPDATE `users` SET `rest_code` = '', `password` = ? WHERE `id` = ?", array (password_hash($pass, PASSWORD_DEFAULT), $id));
                echo '<div class="phdr">修改密码</div>';
                echo '<div class="gmenu"><p>密码修改成功。<br />新密码已发送到您的邮箱</p></div>';
            } else {
                echo '<div class="rmenu"><p>邮件发送失败</p></div>';
            }
        } else {
            echo '<div class="rmenu"><p>错误！<br />' . $error . '</p></div>';
        }
        break;

    default:
        echo '<div class="phdr"><b>找回密码</b></div>';
        echo '<div class="menu"><form action="skl.php?act=sent" method="post">';
        echo '<p>您的用户名：<br/><input type="text" name="nick" /><br/>';
        echo '您的电子邮箱：<br/><input type="text" name="email" /></p>';
        echo '<p><img src="../captcha.php?r=' . rand(1000, 9999) . '" alt="验证码"/><br />';
        echo '<input type="text" size="5" maxlength="5"  name="code"/>&nbsp;请输入验证码</p>';
        echo '<p><input type="submit" value="发送"/></p></form></div>';
        echo '<div class="phdr"><small>密码将发送到您在个人资料中填写的邮箱。<br />注意！如果您未在个人资料中填写邮箱，将无法找回密码</small></div>';
        break;
}

require_once('../incfiles/end.php');
?>