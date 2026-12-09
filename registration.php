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

$textl = '用户注册';
$rootpath = '';
require_once('incfiles/core.php');
require_once('incfiles/head.php');

if (!empty($regban) || !$set['mod_reg']) {
    echo '<p>注册已关闭。</p>';
    require_once("incfiles/end.php");
    exit;
}
echo '<div class="phdr">站点注册</div>';

function regform() {
    echo '<form action="registration.php" method="post"><div class="gmenu"><p>';
    echo '<b>用户名：</b><br/><input type="text" name="nick" maxlength="15" value="' . check($_POST['nick'] ?? '') . '" /><br />';
    echo '<small>最少 2 个，最多 15 个字符。<br />允许使用汉字、英文字母、<br />数字和符号 - = @ ! ? ~ _ ( ) [ ] *</small></p>';
    echo '<p><b>密码：</b><br/><input type="text" name="password" maxlength="20" /><br/>';
    echo '<small>最少 3 个，最多 10 个字符。<br />仅允许使用拉丁字母和数字。</small></p>';
    echo '<p><b>性别：</b><br/><select name="sex"><option value="?">-?-</option><option value="m">男</option><option value="zh">女</option></select></p></div>';
    echo '<div class="menu"><p>姓名：<br/><input type="text" name="imname" maxlength="30" value="' . check($_POST['imname'] ?? '') . '" /><br />';
    echo '<small>最多 30 个字符。</small></p>';
    echo '<p>个人简介：<small>（最多 500 个字符）</small><br/><textarea rows="3" name="about">' . check($_POST['about'] ?? '') . '</textarea></p></div>';
    echo '<div class="gmenu"><p>如果您看不到验证码图片，请在浏览器设置中开启图片显示并刷新页面。<br />';
    echo '<img src="captcha.php?r=' . rand(1000, 9999) . '" alt="验证码"/><br />';
    echo '图片验证码：<br/><input type="text" size="5" maxlength="5"  name="kod"/></p></div>';
    echo '<div class="bmenu"><input type="submit" name="submit" value="注册"/></div></form>';
}

if (isset($_POST['submit'])) {
    $reg_kod = isset($_POST['kod']) ? trim($_POST['kod']) : '';
    $reg_nick = isset($_POST['nick']) ? trim($_POST['nick']) : '';
    $lat_nick = rus_lat(mb_strtolower($reg_nick));
    $reg_pass = isset($_POST['password']) ? trim($_POST['password']) : '';
    $reg_name = isset($_POST['imname']) ? trim($_POST['imname']) : '';
    $reg_about = isset($_POST['about']) ? trim($_POST['about']) : '';
    $reg_sex = isset($_POST['sex']) ? trim($_POST['sex']) : '';
    $error = false;
    if (empty($reg_nick))
        $error = $error . '未输入用户名！<br/>';
    elseif (mb_strlen($reg_nick) < 2 || mb_strlen($reg_nick) > 15)
        $error = $error . '用户名长度不合要求<br />';
    if (!nick_chars_ok($reg_nick))
        $error = $error . '用户名包含非法字符！<br/>';
    if (empty($reg_pass))
        $error = $error . '未输入密码！<br/>';
    elseif (mb_strlen($reg_pass) < 3 || mb_strlen($reg_pass) > 10)
        $error = $error . '密码长度不合要求<br />';
    if (preg_match("/[^\da-zA-Z_]+/", $reg_pass))
        $error = $error . '密码包含非法字符！<br/>';
    if ($reg_sex == 'm' || $reg_sex == 'zh') { }
    else
        $error = $error . '未选择性别！<br/>';
    if (empty($reg_kod) || mb_strlen($reg_kod) < 4)
        $error = $error . '未输入验证码！<br/>';
    elseif (!isset($_SESSION['code']) || $reg_kod != $_SESSION['code'])
        $error = $error . '验证码错误！<br/>';
    unset($_SESSION['code']);
    if (empty($error)) {
        $pass = password_hash($reg_pass, PASSWORD_DEFAULT);
        $reg_name = check(mb_substr($reg_name, 0, 20));
        $reg_about = check(mb_substr($reg_about, 0, 500));
        $reg_sex = check(mb_substr($reg_sex, 0, 2));
        $req = db_query("select * from `users` where `name_lat`=?", array ($lat_nick));
        if ($req->rowCount() != 0) {
            $error = '该昵称已被注册！<br/>请更换其他昵称。<br/>';
        }
    }
    if (empty($error)) {
        $preg = $set['mod_reg'] > 1 ? 1 : 0;
        db_query("INSERT INTO `users` SET
        `name` = ?,
        `name_lat` = ?,
        `password` = ?,
        `imname` = ?,
        `about` = ?,
        `sex` = ?,
        `rights` = '0',
        `ip` = ?,
        `browser` = ?,
        `datereg` = ?,
        `lastdate` = ?,
        `preg` = ?", array ($reg_nick, $lat_nick, $pass, $reg_name, $reg_about, $reg_sex, $ipl, $agn, $realtime, $realtime, $preg));
        $usid = $db->lastInsertId();
        echo "注册成功！<br/>";
        echo "您的 ID：" . $usid . "<br/>";
        echo "您的用户名：" . $reg_nick . "<br/>";
        echo "您的密码：" . $reg_pass . "<br/>";
        if ($set['mod_reg'] == 1) {
            echo '请等待管理员审核通过您的注册申请<br/>';
        } else {
            echo "<br /><a href='login.php'>登录</a><br/><br/>";
        }
    } else {
        echo '<div class="rmenu"><p><b>错误！</b><br />' . $error . '</p></div>';
        regform();
    }
}
else {
    if ($set['mod_reg'] == 1) {
        echo '<div class="rmenu"><p>您的注册申请通过管理员审核后，即可登录后访问网站各板块。<br />审核通常每天进行 1–2 次。</p>';
        echo '<p>请勿注册类似 111、aaa、uuuu 等无意义昵称，此类账号将被直接删除。<br />通过代理服务器注册的所有账号也将一律删除。</p></div>';
    }
    regform();
}

require_once('incfiles/end.php');

?>