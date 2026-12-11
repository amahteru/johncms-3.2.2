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

@ ini_set("max_execution_time", "600");
define('_IN_JOHNCMS', 1);
define('_IN_JOHNADM', 1);

$textl = '管理面板';
require_once ('../incfiles/core.php');

if ($rights < 1) {
    header('Location: ' . $home);
    exit;
}

require_once ('../incfiles/head.php');
$array = array('usr_reg', 'usr_adm', 'usr_list', 'usr_del', 'usr_ban', 'usr_search_nick', 'usr_search_ip', 'mod_ads', 'mod_counters', 'mod_news', 'mod_forum', 'mod_chat', 'sys_set', 'sys_smileys', 'sys_access', 'sys_antispy', 'sys_ipban', 'mod_karma', 'sys_flood');
if (in_array($act, $array) && file_exists($act . '.php')) {
    require_once ($act . '.php');
}
else {
    echo '<div class="phdr"><b>管理面板</b></div>';
    echo '<div class="gmenu"><p><h3><img src="../images/users.png" width="16" height="16" class="left" />&nbsp;用户管理</h3><ul>';
    $regtotal = db_query("SELECT COUNT(*) FROM `users` WHERE `preg`='0'")->fetchColumn();
    if ($regtotal)
        echo '<li><span class="red"><b><a href="index.php?act=usr_reg">待审核注册</a>&nbsp;(' . $regtotal . ')</b></span></li>';
    echo '<li><a href="index.php?act=usr_adm">管理团队</a>&nbsp;(' . db_query("SELECT COUNT(*) FROM `users` WHERE `rights` >= '1'")->fetchColumn() . ')</li>';
    echo '<li><a href="index.php?act=usr_list">用户列表</a>&nbsp;(' . db_query("SELECT COUNT(*) FROM `users` WHERE `preg` = 1")->fetchColumn() . ')</li>';
    $bantotal = db_query("SELECT COUNT(*) FROM `cms_ban_users` WHERE `ban_time` > ?", array ($realtime))->fetchColumn();
    echo '<li><a href="index.php?act=usr_ban">封禁管理</a>&nbsp;(' . $bantotal . ')</li>';
    echo '</ul></p><p><h3><img src="../images/search.png" width="16" height="16" class="left" />&nbsp;搜索</h3><ul>';
    echo '<li><a href="index.php?act=usr_search_nick">按昵称搜索</a></li>';
    echo '<li><a href="index.php?act=usr_search_ip">按 IP 搜索</a></li>';
    echo '</ul></p></div>';
    echo '<div class="menu">';
    if ($rights >= 7) {
        echo '<p><h3><img src="../images/modules.png" width="16" height="16" class="left" />&nbsp;模块</h3><ul>';
        echo '<li><a href="index.php?act=mod_ads">广告</a></li>';
        if ($rights == 9)
            echo '<li><a href="index.php?act=mod_counters">统计代码</a></li>';
        echo '<li><a href="index.php?act=mod_news">新闻</a></li>';
        echo '<li><a href="index.php?act=mod_forum">论坛</a></li>';
        echo '<li><a href="index.php?act=mod_chat">聊天室</a></li>';
        echo '<li><a href="index.php?act=mod_karma">声望</a></li>';
        echo '</ul></p>';
    }
    echo '</div>';
    if ($rights >= 7) {
        echo '<div class="bmenu"><p><h3><img src="../images/settings.png" width="16" height="16" class="left" />&nbsp;系统</h3><ul>';
        if ($rights == 9)
            echo '<li><a href="index.php?act=sys_set">站点设置</a></li>';
        echo '<li><a href="index.php?act=sys_smileys">更新表情</a></li>';
        echo '</ul></p>';
        echo '<p><h3><img src="../images/admin.png" width="16" height="16" class="left" />&nbsp;安全</h3><ul>';
        if ($rights == 9)
            echo '<li><a href="index.php?act=sys_flood">防灌水</a></li>';
        echo '<li><a href="index.php?act=sys_access">访问权限</a></li>';
        echo '<li><a href="index.php?act=sys_antispy">安全扫描</a></li>';
        if ($rights == 9)
            echo '<li><a href="index.php?act=sys_ipban">IP 封禁</a></li>';
        echo '</ul></p></div>';
    }
}

require_once ('../incfiles/end.php');

?>