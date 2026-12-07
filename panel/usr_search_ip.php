<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

$error = array ();
$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$search = $search ? $search : rawurldecode(trim($_GET['search'] ?? ''));
if (isset($_GET['ip']))
    $search = long2ip(intval($_GET['ip']));

    echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 按 IP</div>';
echo '<form action="index.php?act=usr_search_ip" method="post"><div class="gmenu"><p>';
echo '<input type="text" name="search" value="' . checkout($search) . '" />';
echo '<input type="submit" value="搜索" name="submit" /><br />';
echo '</p></div></form>';

if ($search) {
    if (strstr($search, '-')) {
        $array = explode('-', $search);
        $ip = trim($array[0]);
        if (!ip_valid($ip))
            $error[] = '第一个地址输入有误';
        else
            $ip1 = ip2long($ip);
        $ip = trim($array[1]);
        if (!ip_valid($ip))
            $error[] = '第二个地址输入有误';
        else
            $ip2 = ip2long($ip);
    } elseif (strstr($search, '*')) {
        $array = explode('.', $search);
        for ($i = 0; $i < 4; $i++) {
            if (!isset($array[$i]) || $array[$i] == '*') {
                $ipt1[$i] = '0';
                $ipt2[$i] = '255';
            } elseif (is_numeric($array[$i]) && $array[$i] >= 0 && $array[$i] <= 255) {
                $ipt1[$i] = $array[$i];
                $ipt2[$i] = $array[$i];
            } else {
                $error = '地址输入有误';
            }
            $ip1 = ip2long($ipt1[0] . '.' . $ipt1[1] . '.' . $ipt1[2] . '.' . $ipt1[3]);
            $ip2 = ip2long($ipt2[0] . '.' . $ipt2[1] . '.' . $ipt2[2] . '.' . $ipt2[3]);
        }
    } else {
        if (!ip_valid($search)) {
            $error = '地址输入有误';
        } else {
            $ip1 = ip2long($search);
            $ip2 = $ip1;
        }
    }
}

if ($search && !$error) {
    echo '<div class="phdr">查询结果</div>';
    $total = db_query("SELECT COUNT(*) FROM `users` WHERE `ip` BETWEEN " . $ip1 . " AND " . $ip2)->fetchColumn();
    if ($total) {
        $req = db_query("SELECT * FROM `users` WHERE `ip` BETWEEN " . $ip1 . " AND " . $ip2 . " ORDER BY `name` ASC LIMIT " . $start . ", " . $kmess);
        $i = 0;
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo show_user($res, 1, ($rights >= 6 ? 2 : 0));
            echo '</div>';
            ++$i;
        }
    } else {
        echo '<div class="menu"><p>没有找到符合条件的结果</p></div>';
    }
    echo '<div class="phdr">共找到： ' . $total . '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('index.php?act=usr_search_ip&amp;search=' . rawurlencode($search) . '&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php?act=usr_search_ip" method="post"><input type="hidden" name="search" value="' . checkout($search) .
            '" /><input type="text" name="page" size="2"/><input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
    }
    echo '<p><a href="index.php?act=usr_search_ip">重新搜索</a></p>';
} else {
    if ($error)
        echo display_error($error);
    echo '<div class="phdr"><small><b>查询示例：</b><br /><font color="#FF0000">10.5.7.1</font> - 查找单个地址<br />';
    echo '<font color="#FF0000">10.5.7.1-10.5.7.100</font> - 按地址段查找（不能使用掩码符号 * ）<br />';
    echo '<font color="#FF0000">10.5.*.*</font> - 按掩码查找。将找到整个子网，从地址 0 到 255';
    echo '</small></div>';
}

?>