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

$textl = '论坛 - 搜索';
$headmod = 'forumsearch';
require_once ('../incfiles/core.php');

$access_error = '';
if (!$set['mod_forum'] && $rights < 7)
    $access_error = '论坛已关闭';
elseif ($set['mod_forum'] == 1 && !$user_id)
    $access_error = '论坛仅对<a href="../login.php">已登录</a>用户开放';
if ($access_error) {
    require_once ('../incfiles/head.php');
    echo '<div class="rmenu"><p>' . $access_error . '</p></div>';
    require_once ('../incfiles/end.php');
    exit;
}

require_once ('../incfiles/head.php');

echo '<div class="phdr"><b>搜索论坛</b></div>';

$search = isset ($_POST['search']) ? trim($_POST['search']) : '';
$search = $search ? $search : rawurldecode(trim($_GET['search'] ?? ''));
$search = preg_replace("/[^\w\x7F-\xFF\s]/", " ", $search);
$search_t = isset ($_REQUEST['t']) ? 1 : 0;

echo '<div class="gmenu"><form action="search.php" method="post"><p>';
echo '<input type="text" value="' . ($search ? checkout($search) : '') . '" name="search" />';
echo '<input type="submit" value="搜索" name="submit" /><br />';
echo '<input name="t" type="checkbox" value="1" ' . ($search_t ? 'checked="checked"' : '') . ' />&nbsp;仅搜索主题标题';
echo '</p></form></div>';

$error = false;
if ($search && mb_strlen(trim($search)) < 2)
    $error = '搜索关键词不能少于 2 个字符。';
if ($search && mb_strlen($search) > 64)
    $error = '搜索关键词总长度不能超过 64 个字符。';

if ($search && !$error) {
    echo '<div class="bmenu">搜索结果</div>';
    $terms = array_slice(array_unique(preg_split('/\s+/', trim($search))), 0, 5);
    $col = ($search_t || $rights >= 7) ? '`text`' : '`f`.`text`';
    $where = implode(' AND ', array_fill(0, count($terms), $col . ' LIKE ?'));
    $params = array ();
    foreach ($terms as $term)
        $params[] = '%' . addcslashes($term, '%_\\') . '%';
    if ($search_t) {
        $sql_from = "FROM `forum` WHERE " . $where . " AND `type` = 't'" . ($rights >= 7 ? "" : " AND `close` != '1'");
        $sql_select = "SELECT * ";
    }
    elseif ($rights >= 7) {
        $sql_from = "FROM `forum` WHERE " . $where . " AND `type` = 'm'";
        $sql_select = "SELECT * ";
    }
    else {
        $sql_from = "FROM `forum` AS `f` INNER JOIN `forum` AS `t` ON `t`.`id` = `f`.`refid` AND `t`.`type` = 't' WHERE " . $where . " AND `f`.`type` = 'm' AND `f`.`close` != '1' AND `t`.`close` != '1'";
        $sql_select = "SELECT `f`.* ";
    }
    $total = db_query("SELECT COUNT(*) " . $sql_from, $params)->fetchColumn();
    if ($total) {
        $req = db_query($sql_select . $sql_from . " ORDER BY " . ($search_t || $rights >= 7 ? "`id`" : "`f`.`id`") . " DESC LIMIT " . $start . ", " . $kmess, $params);
        $i = 0;
        while ($res = $req->fetch()) {
            echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
            if (!$search_t) {
                $req_t = db_query("SELECT `id`,`text` FROM `forum` WHERE `id` = ? LIMIT 1", array ($res['refid']));
                $res_t = $req_t->fetch();
                echo '<b>' . ($res_t ? $res_t['text'] : '') . '</b><br />';
            }
            else {
                $req_p = db_query("SELECT `text` FROM `forum` WHERE `refid` = ? AND `type` = 'm'" . ($rights >= 7 ? "" : " AND `close` != '1'") . " ORDER BY `id` ASC LIMIT 1", array ($res['id']));
                $res_p = $req_p->fetch();
                echo '<b>' . $res['text'] . '</b><br />';
            }
            echo '<a href="../str/anketa.php?id=' . $res['user_id'] . '">' . $res['from'] . '</a> ';
            echo ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span><br/>';
            $text = $search_t ? ($res_p ? $res_p['text'] : '') : $res['text'];
            $text = checkout(mb_substr($text, 0, 400), 2, 1);
            $text = preg_replace('#\[c\](.*?)\[/c\]#si', '<div class="quote">\1</div>', $text);
            echo $text;
            if (mb_strlen($res['text']) > 400)
                echo '...<a href="index.php?act=post&amp;id=' . $res['id'] . '">阅读全文 &gt;&gt;</a>';
            echo '<br /><a href="index.php?id=' . ($search_t ? $res['id'] : ($res_t ? $res_t['id'] : $res['refid'])) . '">查看主题</a>' . ($search_t ? '' : ' | <a href="index.php?act=post&amp;id=' . $res['id'] . '">查看帖子</a>');
            echo '</div>';
            ++$i;
        }
    }
    else {
        echo '<div class="rmenu"><p>未找到符合条件的内容</p></div>';
    }
    echo '<div class="phdr">共找到匹配项：' . $total . '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('search.php?' . ($search_t ? 't=1&amp;' : '') . 'search=' . rawurlencode($search) . '&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="search.php" method="get">' . ($search_t ? '<input type="hidden" name="t" value="1"/>' : '') . '<input type="hidden" name="search" value="' . htmlspecialchars($search, ENT_QUOTES, 'UTF-8') . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
    }
}
else {
    if ($error)
        echo '<div class="rmenu"><p>错误！<br />' . $error . '</p></div>';
    echo
    '<div class="phdr"><small>关键词长度：最少 2 个字符，最多 64 个字符<br />多个关键词用空格分隔，须同时出现<br />搜索不区分字母大小写，结果按时间从新到旧显示</small></div>';
}

echo '<p>' . ($search ? '<a href="search.php">重新搜索</a><br />' : '') . '<a href="index.php">返回论坛</a></p>';
require_once ('../incfiles/end.php');

?>