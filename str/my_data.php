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

$headmod = 'anketa';
$textl = '编辑个人资料';
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

if (!$user_id) {
    echo display_error('仅限注册用户访问');
    require_once ('../incfiles/end.php');
    exit;
}

if ($id && $id != $user_id && $rights >= 7) {
    $req = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
    if ($req->rowCount()) {
        $user = $req->fetch();
        if ($user['rights'] > $datauser['rights'] || ($user['rights'] == $datauser['rights'] && $rights < 9)) {
            echo display_error('您无权编辑职位不低于您的用户的资料');
            require_once ('../incfiles/end.php');
            exit;
        }
    }
    else {
        echo display_error('该用户不存在');
        require_once ('../incfiles/end.php');
        exit;
    }
}
else {
    $id = false;
    $user = $datauser;
}

if ($id && $rights >= 7 && $act == 'reset' && csrf_check()) {
    db_query("UPDATE `users` SET `set_user` = '', `set_forum` = '', `set_chat` = '' WHERE `id` = ?", array ($user['id']));
    echo '<div class="gmenu"><p>已为用户 <b>' . $user['name'] . '</b> 恢复默认设置<br /><a href="anketa.php?id=' . $user['id'] . '">返回个人资料</a></p></div>';
    require_once ('../incfiles/end.php');
    exit;
}
echo '<div class="phdr"><a href="anketa.php?id=' . $user['id'] . '"><b>' . ($id && $id != $user_id ? '个人资料' : '我的资料') . '</b></a> | 编辑</div>';
if (isset($_GET['delavatar']) && csrf_check()) {
    @unlink('../files/avatar/' . $user['id'] . '.png');
    echo '<div class="rmenu">头像已删除</div>';
} elseif (isset($_GET['delphoto']) && csrf_check()) {
    @unlink('../files/photo/' . $user['id'] . '.jpg');
    @unlink('../files/photo/' . $user['id'] . '_small.jpg');
    echo '<div class="rmenu">照片已删除</div>';
} elseif (isset($_POST['submit'])) {
    $error = array();
    $user['imname'] = isset($_POST['imname']) ? check(mb_substr($_POST['imname'], 0, 25)) : '';
    $user['live'] = isset($_POST['live']) ? check(mb_substr($_POST['live'], 0, 50)) : '';
    $user['dayb'] = isset($_POST['dayb']) ? intval($_POST['dayb']) : 0;
    $user['monthb'] = isset($_POST['monthb']) ? intval($_POST['monthb']) : 0;
    $user['yearofbirth'] = isset($_POST['yearofbirth']) ? intval($_POST['yearofbirth']) : 0;
    $user['about'] = isset($_POST['about']) ? check(mb_substr($_POST['about'], 0, 500)) : '';
    $user['mibile'] = isset($_POST['mibile']) ? check(mb_substr($_POST['mibile'], 0, 40)) : '';
    $user['mail'] = isset($_POST['mail']) ? check(mb_substr($_POST['mail'], 0, 40)) : '';
    $user['mailvis'] = isset($_POST['mailvis']) ? 1 : 0;
    $user['qq'] = trim((string) ($_POST['qq'] ?? ''));
    $user['wechat'] = trim((string) ($_POST['wechat'] ?? ''));
    $user['www'] = isset($_POST['www']) ? check(mb_substr($_POST['www'], 0, 40)) : '';
    $old_name = $user['name'];
    $user['name'] = isset($_POST['name']) ? check(mb_substr($_POST['name'], 0, 20)) : $user['name'];
    $user['status'] = isset($_POST['status']) ? check(mb_substr($_POST['status'], 0, 50)) : '';
    if ($rights == 9) {
        $user['immunity'] = isset($_POST['immunity']) ? 1 : 0;
        $user['karma_off'] = isset($_POST['karma_off']) ? 1 : 0;
    }
    $user['sex'] = isset($_POST['sex']) && $_POST['sex'] == 'm' ? 'm' : 'zh';
    $new_rights = isset($_POST['rights']) ? abs(intval($_POST['rights'])) : (int) $user['rights'];
    $allowed_rights = $rights == 9 ? array (0, 2, 3, 4, 5, 6, 7, 9) : array (0, 2, 3, 4, 5, 6);
    if ($user['id'] != $user_id && in_array($new_rights, $allowed_rights, true))
        $user['rights'] = $new_rights;
    $lat_nick = $user['name_lat'];
    if ($rights >= 7 && $user['name'] !== $old_name) {
        $lat_nick = rus_lat(mb_strtolower($user['name']));
        if (mb_strlen($user['name']) < 2)
            $error[] = '昵称长度不能少于 2 个字符';
        elseif (!nick_chars_ok($user['name']))
            $error[] = '昵称包含不允许的字符';
        elseif (db_query("SELECT COUNT(*) FROM `users` WHERE (`name` = ? OR `name_lat` = ?) AND `id` != ?", array ($user['name'], $lat_nick, $user['id']))->fetchColumn())
            $error[] = '该昵称已被其他用户使用';
    }
    if ($user['dayb'] || $user['monthb'] || $user['yearofbirth']) {
        if ($user['dayb'] < 1 || $user['dayb'] > 31 || $user['monthb'] < 1 || $user['monthb'] > 12)
            $error[] = '出生日期格式不正确';
    }
    if ($user['qq'] !== '' && !preg_match('/^[1-9][0-9]{4,10}$/', $user['qq']))
        $error[] = 'QQ 号必须为 5 到 11 位数字';
    if ($user['wechat'] !== '' && !preg_match('/^[a-zA-Z][a-zA-Z0-9_-]{5,19}$/', $user['wechat']))
        $error[] = '微信号须为 6 到 20 位，以字母开头，只能包含字母、数字、下划线和减号';
    if (!$error) {
        db_query("UPDATE `users` SET
        `imname` = ?,
        `live` = ?,
        `dayb` = ?,
        `monthb` = ?,
        `yearofbirth` = ?,
        `about` = ?,
        `mibile` = ?,
        `mail` = ?,
        `mailvis` = ?,
        `qq` = ?,
        `wechat` = ?,
        `www` = ?
        WHERE `id` = ? LIMIT 1", array ($user['imname'], $user['live'], $user['dayb'], $user['monthb'], $user['yearofbirth'], $user['about'], $user['mibile'], $user['mail'], $user['mailvis'], $user['qq'], $user['wechat'], $user['www'], $user['id']));
        if ($rights >= 7) {
            db_query("UPDATE `users` SET
            `name` = ?,
            `name_lat` = ?,
            `status` = ?,
            `immunity` = ?,
            `karma_off` = ?,
            `sex` = ?,
            `rights` = ?
            WHERE `id` = ? LIMIT 1", array ($user['name'], $lat_nick, $user['status'], $user['immunity'], $user['karma_off'], $user['sex'], $user['rights'], $user['id']));
            if ($user['name'] !== $old_name)
                user_rename_data($old_name, $user['name'], $user['id']);
        }
        echo '<div class="gmenu">资料已保存</div>';
    }
    else {
        echo display_error($error);
    }
}
echo '<form action="my_data.php?id=' . $user['id'] . '" method="post">';
echo '<div class="gmenu"><p><ul>';
echo '<li>用户名：<b>' . $user['name_lat'] . '</b></li>';
if ($rights >= 7) {
    echo '<li>昵称（2-20 字符）：<br /><input type="text" value="' . $user['name'] . '" name="name" /></li>';
    echo '<li>状态（最多 50 字符）：<br /><input type="text" value="' . $user['status'] . '" name="status" /></li>';
    echo '<li><a href="my_pass.php?id=' . $id . '">修改密码</a></li>';
}
else {
    echo '<li><span class="gray">昵称：</span> <b>' . $user['name'] . '</b></li>';
    echo '<li><span class="gray">状态：</span> ' . $user['status'] . '</li>';
}
echo '<li>头像：<br />';
$link = '';
if (file_exists(('../files/avatar/' . $user['id'] . '.png'))) {
    echo '<img src="../files/avatar/' . $user['id'] . '.png" width="32" height="32" alt="' . $user['name'] . '" /><br />';
    $link = ' | <a href="my_data.php?id=' . $user['id'] . '&amp;delavatar&amp;token=' . csrf_token() . '">删除</a>';
}
echo '<small><a href="my_images.php?act=up_avatar&amp;id=' . $user['id'] . '">上传</a> | <a href="avatar.php?id=' . $user['id'] . '">选择</a>' . $link . '</small></li>';
echo '<li>照片：<br />';
$link = '';
if (file_exists(('../files/photo/' . $user['id'] . '_small.jpg'))) {
    echo '<a href="../files/photo/' . $user['id'] . '.jpg"><img src="../files/photo/' . $user['id'] . '_small.jpg" alt="' . $user['name'] . '" border="0" /></a><br />';
    $link = ' | <a href="my_data.php?id=' . $user['id'] . '&amp;delphoto&amp;token=' . csrf_token() . '">删除</a>';
}
echo '<small><a href="my_images.php?act=up_photo&amp;id=' . $user['id'] . '">上传</a>' . $link . '</small></li>';
echo '</ul></p></div>';
echo '<div class="menu"><p><h3><img src="../images/contacts.png" width="16" height="16" class="left" />&nbsp;基本信息</h3><ul>';
echo '<li><span class="gray">姓名：</span><br /><input type="text" value="' . $user['imname'] . '" name="imname" /></li>';
echo '<li><span class="gray">出生日期（日.月.年）</span><br />';
echo '<input type="text" value="' . $user['dayb'] . '" size="2" maxlength="2" name="dayb" />.';
echo '<input type="text" value="' . $user['monthb'] . '" size="2" maxlength="2" name="monthb" />.';
echo '<input type="text" value="' . $user['yearofbirth'] . '" size="4" maxlength="4" name="yearofbirth" /></li>';
echo '<li><span class="gray">城市：</span><br /><input type="text" value="' . $user['live'] . '" name="live" /></li>';
echo '<li><span class="gray">个人简介：</span><br /><textarea cols="20" rows="4" name="about">' . str_replace('<br />', "\r\n", $user['about']) . '</textarea></li>';
echo '</ul></p>';
echo '<p><h3><img src="../images/mail.png" width="16" height="16" class="left" />&nbsp;联系方式</h3><ul>';
echo '<li><span class="gray">手机号：</span><br /><input type="text" value="' . $user['mibile'] . '" name="mibile" /></li>';
echo '<li><span class="gray">电子邮箱：</span><br /><small>注意！请准确填写您的电子邮箱地址！<br />找回密码时将发送到此邮箱。</small><br />';
echo '<input type="text" value="' . $user['mail'] . '" name="mail" /><br />';
echo '<input name="mailvis" type="checkbox" value="1" ' . ($user['mailvis'] ? 'checked="checked"' : '') . ' />&nbsp;在个人资料中显示</li>';
echo '<li><span class="gray">QQ：</span><br /><input type="text" value="' . htmlspecialchars($user['qq'], ENT_QUOTES, 'UTF-8') . '" name="qq" size="11" maxlength="11" /></li>';
echo '<li><span class="gray">微信号：</span><br /><input type="text" value="' . htmlspecialchars($user['wechat'], ENT_QUOTES, 'UTF-8') . '" name="wechat" maxlength="20" /></li>';
echo '<li><span class="gray">个人网站：</span><br /><input type="text" value="' . $user['www'] . '" name="www" /></li>';
echo '</ul></p></div>';
if ($rights >= 7) {
    echo '<div class="rmenu"><p><h3><img src="../images/settings.png" width="16" height="16" class="left" />&nbsp;管理设置</h3><ul>';
    if ($rights == 9) {
        echo '<li><input name="immunity" type="checkbox" value="1" ' . ($user['immunity'] ? 'checked="checked"' : '') . ' />&nbsp;<span class="green"><b>免封禁保护</b></span></li>';
        echo '<li><input name="karma_off" type="checkbox" value="1" ' . ($user['karma_off'] ? 'checked="checked"' : '') . ' />&nbsp;<span class="red"><b>禁用声望功能</b></span></li>';
    }
    echo '<li><a href="my_pass.php?id=' . $user['id'] . '">修改密码</a></li>';
    echo '<li><a href="my_data.php?act=reset&amp;id=' . $user['id'] . '&amp;token=' . csrf_token() . '">重置设置</a></li>';
    echo '<li>性别：<br />';
    echo '<input type="radio" value="m" name="sex" ' . ($user['sex'] == 'm' ? 'checked="checked"' : '') . '/>&nbsp;男<br />';
    echo '<input type="radio" value="zh" name="sex" ' . ($user['sex'] == 'zh' ? 'checked="checked"' : '') . '/>&nbsp;女</li>';
    echo '</ul></p>';
    if ($user['id'] != $user_id) {
        echo '<p><h3><img src="../images/admin.png" width="16" height="16" class="left" />&nbsp;网站职位</h3><ul>';
        if ($user['rights'] == 1)
            echo '<span class="gray">当前职位：执法员（旧版职位，已不再任命；不选择新职位则保持不变）</span><br />';
        echo '<input type="radio" value="0" name="rights" ' . (!$user['rights'] ? 'checked="checked"' : '') . '/>&nbsp;<b>普通用户</b><br />';
        echo '<input type="radio" value="2" name="rights" ' . ($user['rights'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;聊天室版主<br />';
        echo '<input type="radio" value="3" name="rights" ' . ($user['rights'] == 3 ? 'checked="checked"' : '') . '/>&nbsp;论坛版主<br />';
        echo '<input type="radio" value="4" name="rights" ' . ($user['rights'] == 4 ? 'checked="checked"' : '') . '/>&nbsp;下载区版主<br />';
        echo '<input type="radio" value="5" name="rights" ' . ($user['rights'] == 5 ? 'checked="checked"' : '') . '/>&nbsp;文库版主<br />';
        echo '<input type="radio" value="6" name="rights" ' . ($user['rights'] == 6 ? 'checked="checked"' : '') . '/>&nbsp;超级版主<br />';
        if ($rights == 9) {
            echo '<input type="radio" value="7" name="rights" ' . ($user['rights'] == 7 ? 'checked="checked"' : '') . '/>&nbsp;管理员<br />';
            echo '<input type="radio" value="9" name="rights" ' . ($user['rights'] == 9 ? 'checked="checked"' : '') . '/>&nbsp;<span class="red"><b>超级管理员</b></span><br />';
        }
        echo '</ul></p>';
    }
    echo '</div>';
}
echo '<div class="gmenu"><input type="submit" value="保存" name="submit" /></div>';
echo '</form>';
echo '<div class="phdr"><a href="anketa.php' . ($id ? '?id=' . $id : '') . '">返回个人资料</a></div>';

require_once ('../incfiles/end.php');

?>