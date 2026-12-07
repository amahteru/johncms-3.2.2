<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

$search = isset ($_POST['search']) ? trim($_POST['search']) : '';
$search = $search ? $search : rawurldecode(trim($_GET['search'] ?? ''));

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 按昵称搜索</div>';
echo '<form action="index.php?act=usr_search_nick" method="post"><div class="gmenu"><p>';
echo '<input type="text" name="search" value="' . checkout($search) . '" />';
echo '<input type="submit" value="搜索" name="submit" /><br />';
echo '</p></div></form>';

$error = false;
if (!empty ($search) && (mb_strlen($search) < 2 || mb_strlen($search) > 20))
    $error = '<div>昵称长度不正确。最少 2 个，最多 20 个字符。</div>';
if (preg_match("/[^1-9a-z\-\@\*\(\)\?\!\~\_\=\[\]]+/", rus_lat(mb_strtolower($search))))
    $error .= '<div>含有非法字符</div>';

if ($search && !$error) {
    echo '<div class="phdr">查询结果</div>';
    $search_db = rus_lat(mb_strtolower($search));
    $search_db = strtr($search_db, array('_' => '\\_', '%' => '\\%', '*' => '%'));
    $search_db = '%' . $search_db . '%';
    $req = db_query("SELECT COUNT(*) FROM `users` WHERE `name_lat` LIKE ?", array ($search_db));
    $total = $req->fetchColumn();
    if ($total > 0) {
        $req = db_query("SELECT * FROM `users` WHERE `name_lat` LIKE ? ORDER BY `name` ASC LIMIT " . $start . ", " . $kmess, array ($search_db));
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo show_user($res, 1, ($rights >= 6 ? 2 : 0));
            echo '</div>';
            ++$i;
        }
    }
    else {
        echo '<div class="menu"><p>没有找到符合条件的结果</p></div>';
    }
    echo '<div class="phdr">共找到： ' . $total . '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('index.php?act=usr_search_nick&amp;' . ($search_t ? 't=1&amp;' : '') . 'search=' . rawurlencode($search) . '&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php?act=usr_search_nick" method="post"><input type="hidden" name="search" value="' . checkout($search) . '" /><input type="text" name="page" size="2"/><input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
    }
    echo '<p><a href="index.php?act=usr_search_nick">重新搜索</a></p>';
}
else {
    if ($error)
        echo '<div class="rmenu"><p>错误！<br />' . $error . '</p></div>';
    echo '<div class="phdr"><small>';
    echo '按用户昵称搜索 (NickName) 不区分大小写，也就是说, <b>UsEr</b> 和 <b>user</b> 搜索结果相同。';
    echo '<br />搜索词会被转写，例如要查找昵称 ДИМА，您可以输入 dima, 结果是一样的。';
    echo '</small></div>';
}

?>