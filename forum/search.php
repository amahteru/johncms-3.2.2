<?php

define('_IN_JOHNCMS', 1);

$textl = '论坛搜索';
$headmod = 'forumsearch';
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

echo '<div class="phdr"><b>论坛搜索</b></div>';

$search = isset ($_POST['search']) ? trim($_POST['search']) : '';
$search = $search ? $search : rawurldecode(trim($_GET['search'] ?? ''));
$search = preg_replace("/[^\w\x7F-\xFF\s]/", " ", $search);
$search_t = isset ($_REQUEST['t']) ? 1 : 0;

echo '<div class="gmenu"><form action="search.php" method="post"><p>';
echo '<input type="text" value="' . ($search ? checkout($search) : '') . '" name="search" />';
echo '<input type="submit" value="搜索" name="submit" /><br />';
echo '<input name="t" type="checkbox" value="1" ' . ($search_t ? 'checked="checked"' : '') . ' />&nbsp;在主题标题中搜索';
echo '</p></form></div>';

$error = false;
if ($search && mb_strlen($search) < 4)
    $error = '搜索词总长度不能少于 4 个字。';
if ($search && mb_strlen($search) > 64)
    $error = '搜索词总长度不能超过 64 个字。';

if ($search && !$error) {
    echo '<div class="bmenu">搜索结果</div>';
    $total = db_query("SELECT COUNT(*) FROM `forum`
    WHERE MATCH (`text`) AGAINST (?)
    AND `type` = ?" . ($rights >= 7 ? "" :
    " AND `close` != '1'"), array ($search, $search_t ? 't' : 'm'))->fetchColumn();
    if ($total) {
        $req = db_query("SELECT * FROM `forum` WHERE MATCH (`text`) AGAINST (?) AND `type` = ? LIMIT " . $start . ", " . $kmess, array ($search, $search_t ? 't' : 'm'));
        while ($res = $req->fetch()) {
            echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
            if (!$search_t) {
                $req_t = db_query("SELECT `id`,`text` FROM `forum` WHERE `id` = ? LIMIT 1", array ($res['refid']));
                $res_t = $req_t->fetch();
                echo '<b>' . $res_t['text'] . '</b><br />';
            }
            else {
                $req_p = db_query("SELECT `text` FROM `forum` WHERE `refid` = ? ORDER BY `id` ASC LIMIT 1", array ($res['id']));
                $res_p = $req_p->fetch();
                echo '<b>' . $res['text'] . '</b><br />';
            }
            echo '<a href="../str/anketa.php?id=' . $res['user_id'] . '">' . $res['from'] . '</a> ';
            echo ' <span class="gray">(' . date("d.m.Y / H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span><br/>';
            $text = $search_t ? $res_p['text'] : $res['text'];
            $text = checkout(mb_substr($text, 0, 400), 2, 1);
            $text = preg_replace('#\[c\](.*?)\[/c\]#si', '<div class="quote">\1</div>', $text);
            echo $text;
            if (mb_strlen($res['text']) > 400)
                echo '...<a href="index.php?act=post&amp;id=' . $res['id'] . '">全部阅读 &gt;&gt;</a>';
            echo '<br /><a href="index.php?id=' . ($search_t ? $res['id'] : $res_t['id']) . '">返回主题</a>' . ($search_t ? '' : ' | <a href="index.php?act=post&amp;id=' . $res['id'] . '">查看该帖子</a>');
            echo '</div>';
            ++$i;
        }
    }
    else {
        echo '<div class="rmenu"><p>没有找到符合条件的结果</p></div>';
    }
    echo '<div class="phdr">匹配总数： ' . $total . '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('search.php?' . ($search_t ? 't=1&amp;' : '') . 'search=' . rawurlencode($search) . '&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php" method="get"><input type="hidden" name="id" value="' . $id . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
    }
}
else {
    if ($error)
        echo '<div class="rmenu"><p>错误！<br />' . $error . '</p></div>';
    echo
    '<div class="phdr"><small>搜索词长度：最少 4，最多 64。<br />搜索不区分大小写<br />结果按相关度排序</small></div>';
}

echo '<p>' . ($search ? '<a href="search.php">重新搜索</a><br />' : '') . '<a href="index.php">返回论坛</a></p>';
require_once ('../incfiles/end.php');

?>