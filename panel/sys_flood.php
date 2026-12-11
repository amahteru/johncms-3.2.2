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

defined('_IN_JOHNADM') or die('禁止直接访问');
if ($rights != 9) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}

$set_af = isset($set['antiflood']) ? unserialize($set['antiflood']) : array ();
echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 防灌水设置</div>';
if (isset($_POST['submit']) || isset($_POST['save'])) {
    $set_af['mode'] = isset($_POST['mode']) && $_POST['mode'] > 0 && $_POST['mode'] < 5 ? intval($_POST['mode']) : 1;
    $set_af['day'] = isset($_POST['day']) ? intval($_POST['day']) : 10;
    $set_af['night'] = isset($_POST['night']) ? intval($_POST['night']) : 30;
    $set_af['dayfrom'] = isset($_POST['dayfrom']) ? intval($_POST['dayfrom']) : 10;
    $set_af['dayto'] = isset($_POST['dayto']) ? intval($_POST['dayto']) : 22;
    if ($set_af['day'] < 4)
        $set_af['day'] = 4;
    if ($set_af['day'] > 300)
        $set_af['day'] = 300;
    if ($set_af['night'] < 4)
        $set_af['night'] = 4;
    if ($set_af['night'] > 300)
        $set_af['night'] = 300;
    if ($set_af['dayfrom'] < 6)
        $set_af['dayfrom'] = 6;
    if ($set_af['dayfrom'] > 12)
        $set_af['dayfrom'] = 12;
    if ($set_af['dayto'] < 17)
        $set_af['dayto'] = 17;
    if ($set_af['dayto'] > 23)
        $set_af['dayto'] = 23;
    db_query("UPDATE `cms_settings` SET `val` = ? WHERE `key` = 'antiflood' LIMIT 1", array (serialize($set_af)));
    echo '<div class="rmenu">设置已保存</div>';
} elseif (empty($set_af) || (isset($_GET['reset']) && csrf_check())) {
    echo '<div class="rmenu">已恢复默认设置</div>';
    $set_af['mode'] = 2;
    $set_af['day'] = 10;
    $set_af['night'] = 30;
    $set_af['dayfrom'] = 10;
    $set_af['dayto'] = 22;
    db_query("DELETE FROM `cms_settings` WHERE `key` = 'antiflood' LIMIT 1");
    db_query("INSERT INTO `cms_settings` SET `key` = 'antiflood', `val` = ?", array (serialize($set_af)));
}
echo '<form action="index.php?act=sys_flood" method="post">';
echo '<div class="gmenu"><p><h3>工作模式</h3><table cellspacing="2">
<tr><td valign="top"><input type="radio" name="mode" value="3" ' . ($set_af['mode'] == 3 ? 'checked="checked"' : '') . '/></td><td><b>日间</b></td></tr>
<tr><td valign="top"><input type="radio" name="mode" value="4" ' . ($set_af['mode'] == 4 ? 'checked="checked"' : '') . '/></td><td><b>夜间</b></td></tr>
<tr><td valign="top"><input type="radio" name="mode" value="2" ' . ($set_af['mode'] == 2 ? 'checked="checked"' : '') . '/></td><td><b>日间 / 夜间</b><br /><small>根据设定的时间段自动在日间和夜间模式之间切换</small></td></tr>
<tr><td valign="top"><input type="radio" name="mode" value="1" ' . ($set_af['mode'] == 1 ? 'checked="checked"' : '') . '/></td><td><b>自适应</b><br /><small>当管理团队成员在线时使用“日间”模式，否则自动切换为“夜间”模式</small></td></tr>
</table></p><p><input type="submit" name="save" value="应用"/></p></div>';
echo '<div class="menu"><p><h3>防灌水间隔（秒）</h3>';
echo '<input name="day" size="3" value="' . $set_af['day'] . '" maxlength="3" />&nbsp;日间<br />';
echo '<input name="night" size="3" value="' . $set_af['night'] . '" maxlength="3" />&nbsp;夜间';
echo '<br /><small>最少 4 秒，最多 300 秒</small></p>';
echo '<p><h3>日间时段</h3>';
echo '<input name="dayfrom" size="2" value="' . $set_af['dayfrom'] . '" maxlength="2" style="text-align:right"/>:00&nbsp;日间开始 <span class="gray">(6-12)</span><br />';
echo '<input name="dayto" size="2" value="' . $set_af['dayto'] . '" maxlength="2" style="text-align:right"/>:00&nbsp;日间结束 <span class="gray">(17-23)</span>';
echo '</p><p><input type="submit" name="submit" value="保存"/></p></div></form>';
echo '<div class="phdr"><a href="index.php?act=sys_flood&amp;reset&amp;token=' . csrf_token() . '">重置设置</a></div>';
echo '<p><a href="index.php">管理面板</a></p>';

?>