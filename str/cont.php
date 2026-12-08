<?php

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
        case "trans" :
            include ("../pages/trans.$ras_pages");
            echo '<p><a href="' . htmlspecialchars(getenv("HTTP_REFERER")) . '">返回</a><br/>';
            break;

        case "add" :
            echo "<form action='cont.php?act=edit&amp;add=1' method='post'>请输入昵称<br/>";
            echo "<input type='text' name='nik' value='' /><br/>
 <input type='submit' value='添加' />
  </form>";
            echo "<p><a href='?'>返回列表</a><br/>";
            break;

        case "edit" :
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
                if ($adc1 == 1) {
                    if ($addc1 == 1) {
                        db_query("delete from `privat` where me=? and cont=?", array ($login, $nik));
                        echo "已删除联系人<br/>";
                    }
                    else {
                        echo "数据库中不存在该用户名<br/>";
                    }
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
                    echo "该用户不存在<br/><a href='?'>返回联系人</a><br/>";
                    break;
                }
                $adresat = $userr['name'];
                $contime = db_query("select * from `privat` where me=? and cont=?", array ($login, $userr['name']));
                $ctim = $contime->fetch();
                $dtime = $ctim ? date("d.m.Y / H:i", $ctim['time']) : '';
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
                if (($userr['mailact'] ?? null) == 1) {
                    if (!empty ($userr['icq'])) {
                        echo 'ICQ:' . $userr['icq'] . ' <br/> ';
                    }
                    if (!empty ($userr['mail'])) {
                        echo "E-mail:";
                        if ($userr['mailvis'] == 1) {
                            echo "$userr[mail]<br/>";
                        }
                        else {
                            echo "隐藏<br/>";
                        }
                    }
                }
                if (!empty ($userr['www']) && $userr['www'] !== "http://" && stristr($userr['www'], "http://")) {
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
        <input type='checkbox' name='msgtrans' value='1' /> 消息转写
      <br/>
      <input type='submit' value='发送' />
  </form>";
                echo "<p><a href='cont.php?act=trans'>转写</a><br /><a href='smile.php'>表情</a><br /><a href='?'>返回列表</a><br />";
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
                echo '<div class="menu"><a href="?act=write&amp;user=' . $mass1['id'] . '">' . $mass['cont'] . '</a>';
                $ontime = $mass1['lastdate'];
                $ontime2 = $ontime + 300;
                if ($realtime > $ontime2) {
                    echo '<font color="#FF0000"> [Off]</font>';
                }
                else {
                    echo '<font color="#00AA00"> [ON]</font>';
                }
                echo ' <a href="cont.php?act=edit&amp;id=' . $mass1['id'] . '">[X]</a></div>';
            }

            echo '<p><a href="?act=add">添加联系人</a><br />';
            break;
    }
}

echo "<a href='../index.php?act=cab'>个人中心</a></p>";
require_once ("../incfiles/end.php");

?>