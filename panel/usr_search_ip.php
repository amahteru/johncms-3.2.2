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

$error = array ();
$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$search = $search ? $search : rawurldecode(trim($_GET['search'] ?? ''));
if (isset($_GET['ip']))
    $search = trim((string) $_GET['ip']);

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 按 IP 搜索</div>';
echo '<form action="index.php?act=usr_search_ip" method="post"><div class="gmenu"><p>';
echo '<input type="text" name="search" value="' . checkout($search) . '" />';
echo '<input type="submit" value="搜索" name="submit" /><br />';
echo '</p></div></form>';

if ($search) {
    $range = ip_range($search);
    if ($range)
        list($ip1, $ip2) = $range;
    else
        $error[] = 'IP 地址格式无效';
}

if ($search && !$error) {
    echo '<div class="phdr">搜索结果</div>';
    $total = db_query("SELECT COUNT(*) FROM `users` WHERE `ip` BETWEEN ? AND ?", array ($ip1, $ip2))->fetchColumn();
    if ($total) {
        $req = db_query("SELECT * FROM `users` WHERE `ip` BETWEEN ? AND ? ORDER BY `name` ASC LIMIT " . $start . ", " . $kmess, array ($ip1, $ip2));
        $i = 0;
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo show_user($res, 1, ($rights >= 6 ? 2 : 0));
            echo '</div>';
            ++$i;
        }
    } else {
        echo '<div class="menu"><p>未找到符合条件的结果</p></div>';
    }
    echo '<div class="phdr">共找到：' . $total . '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('index.php?act=usr_search_ip&amp;search=' . rawurlencode($search) . '&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php?act=usr_search_ip" method="post"><input type="hidden" name="search" value="' . checkout($search) .
            '" /><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
    }
    echo '<p><a href="index.php?act=usr_search_ip">重新搜索</a></p>';
} else {
    if ($error)
        echo display_error($error);
    echo '<div class="phdr"><small><b>查询示例：</b><br /><font color="#FF0000">10.5.7.1</font> 或 <font color="#FF0000">2001:db8::1</font> - 搜索单个 IP 地址<br />';
    echo '<font color="#FF0000">10.5.7.1-10.5.7.100</font> - 按 IP 地址段搜索<br />';
    echo '<font color="#FF0000">10.5.*.*</font> - 按 IPv4 掩码搜索整个子网<br />';
    echo '<font color="#FF0000">2001:db8::/32</font>、<font color="#FF0000">10.5.0.0/16</font> - 按 CIDR 网段搜索';
    echo '</small></div>';
}

?>