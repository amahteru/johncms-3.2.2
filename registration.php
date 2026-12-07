<?php

define('_IN_JOHNCMS', 1);

$textl = '注册';
$rootpath = '';
require_once('incfiles/core.php');
require_once('incfiles/head.php');

if (!empty($regban) || !$set['mod_reg']) {
    echo '<p>注册已关闭。</p>';
    require_once("incfiles/end.php");
    exit;
}
echo '<div class="phdr">注册新账号</div>';

function regform() {
    echo '<form action="registration.php" method="post"><div class="gmenu"><p>';
    echo '<b>用户名：</b><br/><input type="text" name="nick" maxlength="15" value="' . check($_POST['nick'] ?? '') . '" /><br />';
    echo '<small>最少 2 个，最多 15 个字符。<br />允许使用俄文和拉丁字母,<br />数字和符号 - = @ ! ? ~ _ ( ) [ ] . * （不含 0）</small></p>';
    echo '<p><b>密码：</b><br/><input type="text" name="password" maxlength="20" /><br/>';
    echo '<small>最少 3 个，最多 10 个字符。<br />允许使用拉丁字母和数字。</small></p>';
    echo '<p><b>性别：</b><br/><select name="sex"><option value="?">-?-</option><option value="m">男</option><option value="zh">女</option></select></p></div>';
    echo '<div class="menu"><p>名字：<br/><input type="text" name="imname" maxlength="30" value="' . check($_POST['imname'] ?? '') . '" /><br />';
    echo '<small>最多 30 个字符。</small></p>';
    echo '<p>个人简介： <small>（最多 500 个字符）</small><br/><textarea rows="3" name="about">' . check($_POST['about'] ?? '') . '</textarea></p></div>';
    echo '<div class="gmenu"><p>如果看不到验证码图片，请在浏览器设置中开启图片显示并刷新页面。<br />';
    echo '<img src="captcha.php?r=' . rand(1000, 9999) . '" alt="验证码"/><br />';
    echo '图片中的验证码：<br/><input type="text" size="5" maxlength="5"  name="kod"/></p></div>';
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
        $error = $error . '没有输入用户名！<br/>';
    elseif (mb_strlen($reg_nick) < 2 || mb_strlen($reg_nick) > 15)
        $error = $error . '用户名长度不符合要求<br />';
    if (preg_match("/[^1-9a-z\-\@\*\(\)\?\!\~\_\=\[\]]+/", $lat_nick))
        $error = $error . '用户名含有非法字符！<br/>';
    if (empty($reg_pass))
        $error = $error . '没有输入密码！<br/>';
    elseif (mb_strlen($reg_pass) < 3 || mb_strlen($reg_pass) > 10)
        $error = $error . '密码长度不符合要求<br />';
    if (preg_match("/[^\da-zA-Z_]+/", $reg_pass))
        $error = $error . '密码含有非法字符！<br/>';
    if ($reg_sex == 'm' || $reg_sex == 'zh') { }
    else
        $error = $error . '没有选择性别！<br/>';
    if (empty($reg_kod) || mb_strlen($reg_kod) < 4)
        $error = $error . '没有输入验证码！<br/>';
    elseif ($reg_kod != $_SESSION['code'])
        $error = $error . '验证码错误！<br/>';
    unset($_SESSION['code']);
    if (empty($error)) {
        $pass = password_hash($reg_pass, PASSWORD_DEFAULT);
        $reg_name = check(mb_substr($reg_name, 0, 20));
        $reg_about = check(mb_substr($reg_about, 0, 500));
        $reg_sex = check(mb_substr($reg_sex, 0, 2));
        $req = db_query("select * from `users` where `name_lat`=?", array ($lat_nick));
        if ($req->rowCount() != 0) {
            $error = '该昵称已被注册！<br/>请换一个。<br/>';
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
        echo "您的 id: " . $usid . "<br/>";
        echo "您的用户名： " . $reg_nick . "<br/>";
        echo "您的密码： " . $reg_pass . "<br/>";
        if ($set['mod_reg'] == 1) {
            echo '请等待管理员审核您的注册<br/>';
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
        echo '<div class="rmenu"><p>注册审核通过后，您就可以访问网站的会员版块。<br />每天审核 1 到 2 次。</p>';
        echo '<p>请不要注册 111、aaa、uuuu 之类的昵称，这类账号会被直接删除。<br />通过代理服务器注册的账号也会全部被删除。</p></div>';
    }
    regform();
}

require_once('incfiles/end.php');

?>