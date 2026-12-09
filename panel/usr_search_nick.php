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

$search = isset ($_POST['search']) ? trim($_POST['search']) : '';
$search = $search ? $search : rawurldecode(trim($_GET['search'] ?? ''));

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 按昵称搜索</div>';
echo '<form action="index.php?act=usr_search_nick" method="post"><div class="gmenu"><p>';
echo '<input type="text" name="search" value="' . checkout($search) . '" />';
echo '<input type="submit" value="搜索" name="submit" /><br />';
echo '</p></div></form>';

$error = false;
if (!empty ($search) && (mb_strlen($search) < 2 || mb_strlen($search) > 20))
    $error = '<div>昵称长度无效，允许最少 2 个字符，最多 20 个字符。</div>';
if (!nick_chars_ok($search))
    $error .= '<div>包含不允许的字符</div>';

if ($search && !$error) {
    echo '<div class="phdr">搜索结果</div>';
    $search_db = rus_lat(mb_strtolower($search));
    $search_db = strtr($search_db, array('_' => '\\_', '%' => '\\%', '*' => '%'));
    $search_db = '%' . $search_db . '%';
    $req = db_query("SELECT COUNT(*) FROM `users` WHERE `name_lat` LIKE ?", array ($search_db));
    $total = $req->fetchColumn();
    if ($total > 0) {
        $req = db_query("SELECT * FROM `users` WHERE `name_lat` LIKE ? ORDER BY `name` ASC LIMIT " . $start . ", " . $kmess, array ($search_db));
        $i = 0;
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo show_user($res, 1, ($rights >= 6 ? 2 : 0));
            echo '</div>';
            ++$i;
        }
    }
    else {
        echo '<div class="menu"><p>未找到符合条件的结果</p></div>';
    }
    echo '<div class="phdr">共找到：' . $total . '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('index.php?act=usr_search_nick&amp;' . (!empty($search_t) ? 't=1&amp;' : '') . 'search=' . rawurlencode($search) . '&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php?act=usr_search_nick" method="post"><input type="hidden" name="search" value="' . checkout($search) . '" /><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
    }
    echo '<p><a href="index.php?act=usr_search_nick">重新搜索</a></p>';
}
else {
    if ($error)
        echo '<div class="rmenu"><p>错误！<br />' . $error . '</p></div>';
    echo '<div class="phdr"><small>';
    echo '按用户昵称搜索，不区分大小写。例如 <b>UsEr</b> 和 <b>user</b> 的搜索结果相同。';
    echo '</small></div>';
}

?>