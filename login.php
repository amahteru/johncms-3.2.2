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

$rootpath = '';
require_once('incfiles/core.php');
require_once('incfiles/head.php');
echo '<div class="phdr"><b>登录系统</b></div>';

$error = array ();
$captcha = false;
$display_form = 1;
$user_login = isset($_POST['n']) ? check($_POST['n']) : NULL;
$user_pass = isset($_POST['p']) ? trim($_POST['p']) : '';
$user_mem = isset($_POST['mem']) ? 1 : 0;
$user_code = isset($_POST['code']) ? trim($_POST['code']) : NULL;
if ($user_pass && !$user_login)
    $error[] = '请输入用户名';
if ($user_login && !$user_pass)
    $error[] = '请输入密码';
if ($user_login && (mb_strlen($user_login) < 2 || mb_strlen($user_login) > 20))
    $error[] = '用户名长度须在 2 到 20 个字符之间';
if ($user_pass && (mb_strlen($user_pass) < 3 || mb_strlen($user_pass) > 15))
    $error[] = '密码长度须在 3 到 15 个字符之间';
if (!$error && $user_pass && $user_login) {
    $req = db_query("SELECT * FROM `users` WHERE `name_lat`=? LIMIT 1", array (rus_lat(mb_strtolower($user_login))));
    if ($req->rowCount()) {
        $user = $req->fetch();
        if ($user['failed_login'] > 2) {
            if ($user_code) {
                if (mb_strlen($user_code) > 3 && isset($_SESSION['code']) && $user_code == $_SESSION['code']) {
                    unset($_SESSION['code']);
                    $captcha = true;
                } else {
                    unset($_SESSION['code']);
                    $error[] = '验证码错误';
                }
            } else {
                $display_form = 0;
                echo '<form action="login.php" method="post"><div class="menu"><p><img src="captcha.php?r=' . rand(1000, 9999) . '" alt="验证码"/><br />请输入图片中的验证码：<br/><input type="text" size="5" maxlength="5"  name="code"/><input type="hidden" name="n" value="' . htmlentities($user_login, ENT_QUOTES, 'UTF-8') . '"/><input type="hidden" name="p" value="' . htmlentities($user_pass, ENT_QUOTES, 'UTF-8') . '"/><input type="hidden" name="mem" value="' . $user_mem . '"/><input type="submit" name="submit" value="继续"/></p></div></form>';
            }
        }
        if ($user['failed_login'] < 3 || $captcha) {
            if (password_verify($user_pass, $user['password'])) {
                $display_form = 0;
                $rehash = password_needs_rehash($user['password'], PASSWORD_DEFAULT);
                if ($rehash)
                    $user['password'] = password_hash($user_pass, PASSWORD_DEFAULT);
                db_query("UPDATE `users` SET `failed_login` = '0'" . ($rehash ? ", `password` = ?" : '') . " WHERE `id` = ? LIMIT 1", $rehash ? array ($user['password'], $user['id']) : array ($user['id']));
                if (!$user['preg']) {
                    echo '<div class="rmenu"><p>';
                    if (!empty($user['regadm']))
                        echo '您的注册申请已被拒绝。<br />原因：<br />' . $user['regadm'];
                    else
                        echo '抱歉，您的注册申请尚未审核。<br />请耐心等待。';
                    echo '</p></div>';
                } else {
                    if (($_POST['mem'] ?? null) == 1) {
                        $cuid = base64_encode($user['id']);
                        $cups = md5($user['password']);
                        $cookie = array ('expires' => time() + 3600 * 24 * 365, 'path' => str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), 'samesite' => 'Lax', 'httponly' => true);
                        setcookie("cuid", $cuid, $cookie);
                        setcookie("cups", $cups, $cookie);
                    }
                    $_SESSION['uid'] = $user['id'];
                    $_SESSION['ups'] = $user['password'];
                    db_query("UPDATE `users` SET `sestime` = ? WHERE `id` = ?", array ($realtime, $user['id']));
                    $set_user = empty($user['set_user']) ? array() : unserialize($user['set_user']);
                    if ($user['lastdate'] < ($realtime - 3600) && !empty($set_user['digest']))
                        header('Location: ' . $home . '/index.php?act=digest&last=' . $user['lastdate']);
                    else
                        header('Location: ' . $home . '/index.php');
                    echo '<div class="gmenu"><p><b><a href="index.php?act=digest">进入网站</a></b></p></div>';
                }
            } else {
                if ($user['failed_login'] < 3) {
                    $failed_login = $user['failed_login'] + 1;
                    db_query("UPDATE `users` SET `failed_login` = ? WHERE `id` = ? LIMIT 1", array ($failed_login, $user['id']));
                }
                $error[] = '登录失败，用户名或密码错误';
            }
        }
    } else {
        $error[] = '登录失败，用户名或密码错误';
    }
}

if ($display_form) {
    if ($error)
        echo display_error($error);
    echo '<div class="gmenu"><form action="login.php" method="post">用户名：<br/><input type="text" name="n" value="' . htmlentities($user_login ?? '', ENT_QUOTES, 'UTF-8') . '" maxlength="20"/><br/>密码：<br/><input type="password" name="p" maxlength="20"/><br/><input type="checkbox" name="mem" value="1" checked="checked"/>记住我<br/><input type="submit" value="登录"/></form></div><div class="phdr"><a href="str/skl.php?continue">忘记密码？</a></div>';
}

require_once('incfiles/end.php');

?>