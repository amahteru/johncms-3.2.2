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

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights < 7) {
    header('Location: ' . $home);
    exit;
}

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 访问权限</div>';
if (isset ($_POST['submit'])) {
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_reg'", array (isset ($_POST['reg']) ? intval($_POST['reg']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_forum'", array (isset ($_POST['forum']) ? intval($_POST['forum']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_chat'", array (isset ($_POST['chat']) ? intval($_POST['chat']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_guest'", array (isset ($_POST['guest']) ? intval($_POST['guest']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_lib'", array (isset ($_POST['lib']) ? intval($_POST['lib']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_gal'", array (isset ($_POST['gal']) ? intval($_POST['gal']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_down'", array (isset ($_POST['down']) ? intval($_POST['down']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_lib_comm'", array (isset ($_POST['libcomm']) ? intval($_POST['libcomm']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_gal_comm'", array (isset ($_POST['galcomm']) ? intval($_POST['galcomm']) : 0));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='mod_down_comm'", array (isset ($_POST['downcomm']) ? intval($_POST['downcomm']) : 0));
    $req = db_query("SELECT * FROM `cms_settings`");
    $set = array();
    while ($res = $req->fetch(PDO::FETCH_NUM)) $set[$res[0]] = $res[1];
    echo '<div class="rmenu">设置已保存</div>';
}

echo '<form method="post" action="index.php?act=sys_access">';
if ($set['mod_forum'] == 2)
    $img = 'green';
elseif ($set['mod_forum'] == 1)
    $img = 'yelow';
else
    $img = 'red';
echo '<div class="menu"><p><h3><img src="../images/' . $img . '.gif" width="16" height="16" class="left"/>&nbsp;论坛</h3><div style="font-size: x-small;">
<input type="radio" value="2" name="forum" ' . ($set['mod_forum'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;开放<br />
<input type="radio" value="1" name="forum" ' . ($set['mod_forum'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;仅登录用户<br />
<input type="radio" value="0" name="forum" ' . (!$set['mod_forum'] ? 'checked="checked"' : '') . '/>&nbsp;关闭</div></p>';
if ($set['mod_guest'] == 2)
    $img = 'green';
elseif ($set['mod_guest'] == 1)
    $img = 'yelow';
else
    $img = 'red';
echo '<p><h3><img src="../images/' . $img . '.gif" width="16" height="16" class="left"/>&nbsp;留言板</h3><div style="font-size: x-small;">
<input type="radio" value="2" name="guest" ' . ($set['mod_guest'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;允许游客发言<br />
<input type="radio" value="1" name="guest" ' . ($set['mod_guest'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;开放<br />
<input type="radio" value="0" name="guest" ' . (!$set['mod_guest'] ? 'checked="checked"' : '') . '/>&nbsp;关闭</div></p>';
echo '<p><h3><img src="../images/' . ($set['mod_chat'] ? 'green' : 'red') . '.gif" width="16" height="16" class="left"/>&nbsp;聊天室</h3><div style="font-size: x-small;">
<input type="radio" value="2" name="chat" ' . ($set['mod_chat'] ? 'checked="checked"' : '') . '/>&nbsp;开放<br />
<input type="radio" value="0" name="chat" ' . (!$set['mod_chat'] ? 'checked="checked"' : '') . '/>&nbsp;关闭</div></p>';
if ($set['mod_lib'] == 2)
    $img = 'green';
elseif ($set['mod_lib'] == 1)
    $img = 'yelow';
else
    $img = 'red';
echo '<p><h3><img src="../images/' . $img . '.gif" width="16" height="16" class="left"/>&nbsp;文库</h3><div style="font-size: x-small;">
<input type="radio" value="2" name="lib" ' . ($set['mod_lib'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;开放<br />
<input type="radio" value="1" name="lib" ' . ($set['mod_lib'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;仅登录用户<br />
<input type="radio" value="0" name="lib" ' . (!$set['mod_lib'] ? 'checked="checked"' : '') . '/>&nbsp;关闭<br />
<input name="libcomm" type="checkbox" value="1" ' . ($set['mod_lib_comm'] ? 'checked="checked"' : '') . ' />&nbsp;评论</div></p>';
if ($set['mod_gal'] == 2)
    $img = 'green';
elseif ($set['mod_gal'] == 1)
    $img = 'yelow';
else
    $img = 'red';
echo '<p><h3><img src="../images/' . $img . '.gif" width="16" height="16" class="left"/>&nbsp;相册</h3><div style="font-size: x-small;">
<input type="radio" value="2" name="gal" ' . ($set['mod_gal'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;开放<br />
<input type="radio" value="1" name="gal" ' . ($set['mod_gal'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;仅登录用户<br />
<input type="radio" value="0" name="gal" ' . (!$set['mod_gal'] ? 'checked="checked"' : '') . '/>&nbsp;关闭<br />
<input name="galcomm" type="checkbox" value="1" ' . ($set['mod_gal_comm'] ? 'checked="checked"' : '') . ' />&nbsp;评论</div></p>';
if ($set['mod_down'] == 2)
    $img = 'green';
elseif ($set['mod_down'] == 1)
    $img = 'yelow';
else
    $img = 'red';
echo '<p><h3><img src="../images/' . $img . '.gif" width="16" height="16" class="left"/>&nbsp;下载区</h3><div style="font-size: x-small;">
<input type="radio" value="2" name="down" ' . ($set['mod_down'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;开放<br />
<input type="radio" value="1" name="down" ' . ($set['mod_down'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;仅登录用户<br />
<input type="radio" value="0" name="down" ' . (!$set['mod_down'] ? 'checked="checked"' : '') . '/>&nbsp;关闭<br />
<input name="downcomm" type="checkbox" value="1" ' . ($set['mod_down_comm'] ? 'checked="checked"' : '') . ' />&nbsp;评论</div></p></div>';
if ($set['mod_reg'] == 2)
    $img = 'green';
elseif ($set['mod_reg'] == 1)
    $img = 'yelow';
else
    $img = 'red';
echo '<div class="gmenu"><h3><img src="../images/' . $img . '.gif" width="16" height="16" class="left"/>&nbsp;注册</h3><div style="font-size: x-small;">
<input type="radio" value="2" name="reg" ' . ($set['mod_reg'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;开放<br />
<input type="radio" value="1" name="reg" ' . ($set['mod_reg'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;需要审核<br />
<input type="radio" value="0" name="reg" ' . (!$set['mod_reg'] ? 'checked="checked"' : '') . '/>&nbsp;关闭</div></div>';
echo '<div class="phdr"><small>管理员始终可以访问所有已关闭的模块和评论。</small></div>';
echo '<p><input type="submit" name="submit" id="button" value="保存" /></p>';
echo '<p><a href="index.php">管理面板</a></p>';
echo '</form>';

?>