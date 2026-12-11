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
$headmod = 'ignor';
$textl = '黑名单';
require_once ("../incfiles/core.php");
require_once ("../incfiles/head.php");
if (!empty ($_SESSION['uid'])) {
    if (!empty ($_GET['act'])) {
        $act = $_GET['act'];
    }
    switch ($act) {
        case "add" :
            echo '<div class="phdr">加入黑名单</div>';
            echo "<form action='ignor.php?act=edit&amp;add=1&amp;token=" . csrf_token() . "' method='post'>
	 请输入昵称<br/>";
            echo "<input type='text' name='nik' value='' /><br/>
 <input type='submit' value='添加' />
  </form>";
            echo '<p><a href="ignor.php">返回列表</a><br/>';
            break;

        case "edit" :
            if (!csrf_check()) {
                echo "错误！<br/><a href='ignor.php'>返回列表</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            if (!empty ($_POST['nik'])) {
                $nik = check($_POST['nik']);
            }
            elseif (!empty ($_GET['nik'])) {
                $nik = check($_GET['nik']);
            }
            else {
                if (empty ($_GET['id'])) {
                    echo "错误！<br/><a href='ignor.php'>返回列表</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                $nk = db_query("select * from `users` where id=?", array ($id));
                $nk1 = $nk->fetch();
                $nik = $nk1['name'] ?? null;
            }
            $add = empty($_GET['add']) ? 0 : intval($_GET['add']);
            $adc = db_query("select * from `privat` where me=? and ignor=?", array ($login, $nik));
            $adc1 = $adc->rowCount();
            $addc = db_query("select * from `users` where name=?", array ($nik));
            $addc2 = $addc->fetch();
            $addc1 = $addc->rowCount();
            if ($add == 1) {
                if (($addc2['rights'] ?? null) >= 1 || empty($nik)) {
                    echo '<p>不能将管理人员加入黑名单！<br/><a href="ignor.php">返回列表</a></p>';
                    require_once ("../incfiles/end.php");
                    exit;
                }
                if ($adc1 == 0) {
                    if ($addc1 == 1) {
                        db_query("insert into `privat` values(0,'','',?,'','','','','0',?,'',?,'')", array ($realtime, $login, $nik));
                        echo "已将该用户加入黑名单<br/>";
                    }
                    else {
                        echo "数据库中不存在该用户名<br/>";
                    }
                }
                else {
                    echo "该用户已在您的黑名单中<br/>";
                }
            }
            else {
                if ($adc1 == 1) {
                    if ($addc1 == 1) {
                        db_query("delete from `privat` where me=? and ignor=?", array ($login, $nik));
                        echo "已将该用户移出黑名单<br/>";
                    }
                    else {
                        echo "数据库中不存在该用户名<br/>";
                    }
                }
                else {
                    echo "您的黑名单中没有该用户<br/>";
                }
            }
            echo "<p><a href='?'>返回列表</a><br />";
            break;

        case 'del' :
            $req = db_query("SELECT * FROM `privat` WHERE `id`=? AND `me`=?", array ($id, $login));
            $res = $req->fetch();
            if ($req->rowCount() == 1 && csrf_check()) {
                db_query("DELETE FROM `privat` WHERE `id`=?", array ($id));
                echo '<p>已将用户 <b>' . $res['ignor'] . '</b> 移出黑名单</p>';
            }
            else {
                echo '<p>错误</p>';
            }
            echo '<p><a href="?">黑名单</a><br />';
            break;

        default :
            echo '<div class="phdr">黑名单</div>';
            $ig = db_query("select * from `privat` where me=? and ignor!=''", array ($login));
            $colig = $ig->rowCount();
            while ($mass = $ig->fetch()) {
                $uz = db_query("select * from `users` where name=?", array ($mass['ignor']));
                $mass1 = $uz->fetch();
                echo '<div class="menu">' . $mass['ignor'];
                $ontime = $mass1['lastdate'] ?? null;
                $ontime2 = $ontime + 300;
                if ($realtime > $ontime2) {
                    echo '<font color="#FF0000"> [离线]</font>';
                }
                else {
                    echo '<font color="#00AA00"> [在线]</font>';
                }
                echo ' <a href="ignor.php?act=del&amp;id=' . $mass['id'] . '&amp;token=' . csrf_token() . '">[X]</a></div>';
            }
            echo '<p><a href="?act=add">添加用户到黑名单</a><br />';
            break;
    }
}
else {
    echo '<p>';
}

echo "<a href='../index.php?act=cab'>个人中心</a></p>";
require_once ("../incfiles/end.php");

?>