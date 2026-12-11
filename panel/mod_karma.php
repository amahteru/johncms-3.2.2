<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS v.1.1.0                     30.05.2008                             //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@gazenwagen.com                  //
// Олег Касьянов aka AlkatraZ          alkatraz@gazenwagen.com                //
//                                                                            //
// Плагиат и удаление копирайтов заруганы на ближайших родственников!!!       //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNADM') or die('禁止直接访问');

if ($rights < 7) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}
if ($rights == 9 && $do == 'clean') {
    if (isset($_GET['yes']) && csrf_check()) {
        db_query("TRUNCATE TABLE `karma_users`");
        db_query("OPTIMIZE TABLE `karma_users`");
        db_query("UPDATE `users` SET `karma`='0', `plus_minus`='0|0'");
        db_query("OPTIMIZE TABLE `users`");
        echo '<div class="gmenu">声望已重置</div>';
    }
    else {
        echo '<div class="rmenu"><p>确定要重置声望吗？<br/>';
        echo '<a href="index.php?act=mod_karma&amp;do=clean&amp;yes&amp;token=' . csrf_token() . '">删除</a> | <a href="index.php?act=mod_karma">取消</a></p></div>';
    }
}
echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 声望</div>';
$settings = unserialize($set['karma']);
if (isset($_POST['submit'])) {
    $settings['karma_points'] = isset($_POST['karma_points']) ? abs(intval($_POST['karma_points'])) : 0;
    $settings['karma_time'] = isset($_POST['karma_time']) ? abs(intval($_POST['karma_time'])) : 0;
    $settings['forum'] = isset($_POST['forum']) ? abs(intval($_POST['forum'])) : 0;
    $settings['time'] = isset($_POST['time']) ? abs(intval($_POST['time'])) : 0;
    $settings['on'] = isset($_POST['on']) ? 1 : 0;
    $settings['adm'] = isset($_POST['adm']) ? 1 : 0;
    $settings['karma_time'] = $settings['time'] ? $settings['karma_time'] * 3600 : $settings['karma_time'] * 86400;
    db_query("UPDATE `cms_settings` SET `val` = ? WHERE `key` = 'karma'", array (serialize($settings)));
    echo '<div class="rmenu">设置已保存</div>';
}
$settings['karma_time'] = $settings['time'] ? $settings['karma_time'] / 3600 : $settings['karma_time'] / 86400;
echo '<form action="index.php?act=mod_karma" method="post"><div class="menu">';
echo '<p><h3>每日投票次数</h3><input type="text" name="karma_points" value="' . $settings['karma_points'] . '"/></p>';
echo '<p><h3>投票条件限制</h3><input type="text" name="forum" value="' . $settings['forum'] . '" size="4"/>&nbsp;论坛发帖数<br />
        <input type="text" name="karma_time" value="' . $settings['karma_time'] . '" size="4"/>&nbsp;在线时长<br />';
echo '&nbsp;<input name="time" type="radio" value="1"' . ($settings['time'] ? ' checked="checked"' : '') . '/>&nbsp;小时<br />';
echo '&nbsp;<input name="time" type="radio" value="0"' . (!$settings['time'] ? ' checked="checked"' : '') . '/>&nbsp;天</p>';
echo '<p><h3>基本设置</h3><input type="checkbox" name="on"' . ($settings['on'] ? ' checked="checked"' : '') . '/> 启用模块<br />';
echo '<input type="checkbox" name="adm"' . ($settings['adm'] ? ' checked="checked"' : '') . '/> 禁止给管理团队投票</p>';
echo '<p><input type="submit" value="保存" name="submit" /></p></div>';
echo '</form><div class="phdr">' . ($rights == 9 ? '<a href="index.php?act=mod_karma&amp;do=clean">重置声望</a>' : '<br />') . '</div>';
echo '<p><a href="index.php">管理面板</a></p>';

?>