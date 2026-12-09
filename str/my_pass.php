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

$headmod = 'pass';
$textl = '修改密码';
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
            echo display_error('您无权修改职位不低于您的用户的密码');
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

switch ($act) {
    case 'change' :
        $error = array();
        $oldpass = isset ($_POST['oldpass']) ? trim($_POST['oldpass']) : '';
        $newpass = isset ($_POST['newpass']) ? trim($_POST['newpass']) : '';
        $newconf = isset ($_POST['newconf']) ? trim($_POST['newconf']) : '';
        if ($id) {
            if (!$newpass || !$newconf)
                $error[] = '请填写所有必填项';
        }
        else {
            if (!$oldpass || !$newpass || !$newconf)
                $error[] = '请填写所有必填项';
        }
        if (!$error && !$id && !password_verify($oldpass, $user['password']))
            $error[] = '原密码输入错误';
        if ($newpass != $newconf)
            $error[] = '两次输入的新密码不一致';
        if (preg_match("/[^\da-zA-Z_]+/", $newpass) && !$error)
            $error[] = '新密码包含不允许的字符';
        if (!$error && (strlen($newpass) < 3 || strlen($newpass) > 10))
            $error[] = '密码长度须为 3 到 10 个字符';
        if (!$error) {
            $newhash = password_hash($newpass, PASSWORD_DEFAULT);
            db_query("UPDATE `users` SET `password` = ? WHERE `id` = ? LIMIT 1", array ($newhash, $user['id']));
            if ($user['id'] == $user_id) {
                $_SESSION['ups'] = $newhash;
                if (isset ($_COOKIE['cuid']) && isset ($_COOKIE['cups']))
                    setcookie('cups', md5($newhash), array ('expires' => time() + 3600 * 24 * 365, 'path' => str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), 'samesite' => 'Lax', 'httponly' => true));
            }
            echo '<div class="gmenu"><p><b>密码修改成功</b><br />';
            echo '</p></div>';
        }
        else {
            $error[] = '<div><a href="my_pass.php">重试</a></div>';
            echo display_error($error);
        }
        break;

    default :
        echo '<div class="phdr"><b>修改密码：</b>' . $user['name'] . '</div>';
        echo '<form action="my_pass.php?act=change' . ($id ? '&amp;id=' . $id : '') . '" method="post">';
        if (!$id)
            echo '<div class="menu"><p>请输入原密码：<br /><input type="password" name="oldpass" /></p></div>';
        echo '<div class="gmenu"><p>请输入新密码：<br /><input type="password" name="newpass" /><br />确认新密码：<br /><input type="password" name="newconf" />';
        echo '</p><p><input type="submit" value="保存" name="submit" />';
        echo '</p></div></form>';
        echo '<div class="phdr"><small>密码长度为 3-10 个字符，仅允许使用英文字母和数字。</small></div>';
        echo '<p><a href="anketa.php?id=' . $user['id'] . '">返回个人资料</a></p>';
}

require_once ('../incfiles/end.php');

?>