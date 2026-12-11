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

$headmod = 'contacts';
$textl = '联系人';
require_once ("../incfiles/core.php");
require_once ("../incfiles/head.php");
if (!empty ($_SESSION['uid'])) {
    if (!empty ($_GET['act'])) {
        $act = $_GET['act'];
    }
    switch ($act) {

        case "add" :
            echo "<form action='cont.php?act=edit&amp;add=1&amp;token=" . csrf_token() . "' method='post'>请输入昵称<br/>";
            echo "<input type='text' name='nik' value='' /><br/>
 <input type='submit' value='添加' />
  </form>";
            echo "<p><a href='?'>返回列表</a><br/>";
            break;

        case "edit" :
            if (!csrf_check()) {
                echo "错误！<br/><a href='cont.php'>返回列表</a><br/>";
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
                    echo "错误！<br/><a href='cont.php'>返回联系人</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }

                $id = intval($_GET['id']);
                $nk = db_query("select * from `users` where id=?", array ($id));
                $nk1 = $nk->fetch();
                $nik = $nk1['name'] ?? null;
            }
            $add = empty($_GET['add']) ? 0 : intval($_GET['add']);
            $adc = db_query("select * from `privat` where me=? and cont=?", array ($login, $nik));
            $adc1 = $adc->rowCount();
            $addc = db_query("select * from `users` where name=?", array ($nik));
            $addc1 = $addc->rowCount();
            if ($add == 1) {
                if ($adc1 == 0) {
                    if ($addc1 == 1) {
                        db_query("insert into `privat` values(0,'','',?,'','','','','0',?,?,'','')", array ($realtime, $login, $nik));
                        echo "已添加联系人<br/>";
                    }
                    else {
                        echo "数据库中不存在该用户名<br/>";
                    }
                }
                else {
                    echo "该用户已在您的联系人列表中<br/>";
                }
            }
            else {
                if ($adc1 > 0) {
                    db_query("delete from `privat` where me=? and cont=?", array ($login, $nik));
                    echo "已删除联系人<br/>";
                }
                else {
                    echo "您的联系人列表中没有该用户<br/>";
                }
            }
            echo "<p><a href='?'>返回联系人</a><br />";
            break;

        case "write" :
            if (!empty ($_GET['user'])) {
                $messages = db_query("select * from `users` where id=?", array (intval($_GET['user'])));
                $userr = $messages->fetch();
                if (!$userr) {
                    echo "<p>该用户不存在<br/><a href='?'>返回联系人</a><br/>";
                    break;
                }
                $adresat = $userr['name'];
                $contime = db_query("select * from `privat` where me=? and cont=?", array ($login, $userr['name']));
                $ctim = $contime->fetch();
                $dtime = $ctim ? date("Y-m-d H:i", $ctim['time']) : '';
                echo "<form action='pradd.php?act=send' method='post' enctype='multipart/form-data'>
	 收件人：$adresat<br/>";
                echo "姓名：$userr[imname]<br/>";
                if ($userr['sex'] == "m") {
                    echo "男<br/>";
                }
                if ($userr['sex'] == "zh") {
                    echo "女<br/>";
                }
                echo "添加日期：$dtime<br/>";
                if (preg_match('#^https?://[^/\s]#i', $userr['www'] ?? '')) {
                    echo "网站：<a href='" . $userr['www'] . "'>" . $userr['www'] . "</a><br/>";
                }

                echo "<input type='hidden' name='foruser' value='" . $adresat . "' />";
                echo
                " <br />主题：<br />
<input type='text' name='tem' value='' />

<br /> 消息内容：<br />
        <textarea rows='5' name='msg'></textarea><br/>添加附件：<br />
         <input type='file' name='fail'/><hr/>
添加附件（Opera Mini）：<br/><input name='fail1' value =''/>&nbsp;<br/>
<a href='op:fileselect'>选择文件</a><hr/>
      <input type='submit' value='发送' />
  </form>";
                echo "<p><a href='smile.php'>表情</a><br /><a href='?'>返回列表</a><br />";
            }
            else {
                echo '<p>错误：未指定收件人<br/>';
            }
            break;

        default :
            echo '<div class="phdr">联系人</div>';
            $contacts = db_query("select * from `privat` where me=? and cont!=''", array ($login));
            $colcon = $contacts->rowCount();
            while ($mass = $contacts->fetch()) {
                $uz = db_query("select * from `users` where name=?", array ($mass['cont']));
                $mass1 = $uz->fetch();
                echo '<div class="menu">' . ($mass1 ? '<a href="?act=write&amp;user=' . $mass1['id'] . '">' . $mass['cont'] . '</a>' : $mass['cont']);
                $ontime = $mass1 ? $mass1['lastdate'] : 0;
                $ontime2 = $ontime + 300;
                if ($realtime > $ontime2) {
                    echo '<font color="#FF0000"> [离线]</font>';
                }
                else {
                    echo '<font color="#00AA00"> [在线]</font>';
                }
                echo ' <a href="cont.php?act=edit&amp;' . ($mass1 ? 'id=' . $mass1['id'] : 'nik=' . urlencode($mass['cont'])) . '&amp;token=' . csrf_token() . '">[X]</a></div>';
            }

            echo '<p><a href="?act=add">添加联系人</a><br />';
            break;
    }
}
else {
    echo '<p>';
}

echo "<a href='../index.php?act=cab'>个人中心</a></p>";
require_once ("../incfiles/end.php");

?>