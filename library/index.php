<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                                                                    //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@johncms.com                     //
// Олег Касьянов aka AlkatraZ          alkatraz@johncms.com                   //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

define('_IN_JOHNCMS', 1);

$headmod = 'lib';
$textl = '文库';
require_once ("../incfiles/core.php");

$error = '';
if (!$set['mod_lib'] && $rights < 7)
    $error = '文库已关闭';
elseif ($set['mod_lib'] == 1 && !$user_id)
    $error = '文库仅对<a href="../login.php">已登录</a>用户开放';
if ($error) {
    require_once ("../incfiles/head.php");
    echo '<div class="rmenu"><p>' . $error . '</p></div>';
    require_once ("../incfiles/end.php");
    exit;
}

if (empty ($id)) {
    $textl = '文库';
}
else {
    $req = db_query("SELECT * FROM `lib` WHERE `id`= ? LIMIT 1", array ($id));
    $zag = $req->fetch();
    if ($zag && $zag['type'] == 'bk' && !$zag['moder'] && $rights != 5 && $rights < 6 && (!$user_id || $zag['avtor'] !== $login))
        $zag = false;
    $title = ($zag['type'] ?? null) == 'bk' ? $zag['name'] : ($zag['text'] ?? '');
    $hdr = htmlentities(mb_substr($title, 0, 30), ENT_QUOTES, 'UTF-8');
    $textl = mb_strlen($title) > 30 ? $hdr . '...' : $hdr;
}
require_once ("../incfiles/head.php");

$do
    = array('java', 'symb', 'search', 'new', 'moder', 'addkomm', 'komm', 'del', 'edit', 'load', 'write', 'mkcat', 'topread');
if (in_array($act, $do
        ) ) {
        require_once ($act . '.php');
}
else {
    if (!$set['mod_lib'])
        echo '<p><font color="#FF0000"><b>文库已关闭！</b></font></p>';
    if (!$id) {
        echo '<div class="phdr"><b>文库</b></div>';
        if ($rights == 5 || $rights >= 6) {
            $req = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'bk' AND `moder` = '0'");
            $res = $req->fetchColumn();
            if ($res > 0)
                echo '<div class="rmenu">有 <a href="index.php?act=moder">' . $res . '</a> 篇文章等待审核</div>';
        }
        $old = $realtime - (3 * 24 * 3600);
        $req = db_query("SELECT COUNT(*) FROM `lib` WHERE `time` > ? AND `type`='bk' AND `moder`='1'", array ($old));
        $res = $req->fetchColumn();
        echo '<div class="gmenu"><p>';
        if ($res > 0)
            echo '<a href="index.php?act=new">最新文章</a> (' . $res . ')<br/>';
        echo '<a href="index.php?act=topread">热门文章</a></p></div>';
        $id = 0;
        $tip = "cat";
    }
    else {
        $tip = $zag['type'] ?? null;
        if ($tip == "cat") {
            echo '<div class="phdr"><b>' . htmlentities($zag['text'], ENT_QUOTES, 'UTF-8') . '</b></div>';
        }
    }
    switch ($tip) {
        case 'cat' :
            $req = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'cat' AND `refid` = ?", array ($id));
            $totalcat = $req->fetchColumn();
            $bkz = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'bk' AND `refid` = ? AND `moder`='1'", array ($id));
            $totalbk = $bkz->fetchColumn();
            if ($totalcat > 0) {
                $total = $totalcat;
                $req = db_query("SELECT `id`, `text`  FROM `lib` WHERE `type` = 'cat' AND `refid` = ? LIMIT " . $start . "," . $kmess, array ($id));
                $i = 0;
                while ($cat1 = $req->fetch()) {
                    $cat2 = db_query("select `id` from `lib` where type = 'cat' and refid = ?", array ($cat1['id']));
                    $totalcat2 = $cat2->rowCount();
                    $bk2 = db_query("select `id` from `lib` where type = 'bk' and refid = ? and moder='1'", array ($cat1['id']));
                    $totalbk2 = $bk2->rowCount();
                    if ($totalcat2 != 0) {
                        $kol = "$totalcat2 个分类";
                    }
                    elseif ($totalbk2 != 0) {
                        $kol = "$totalbk2 篇文章";
                    }
                    else {
                        $kol = "0";
                    }
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    echo '<a href="index.php?id=' . $cat1['id'] . '">' . $cat1['text'] . '</a>(' . $kol . ')</div>';
                    ++$i;
                }
                echo '<div class="phdr">分类总数：' . $totalcat . '</div>';
            }
            elseif ($totalbk > 0) {
                $total = $totalbk;
                $bk = db_query("select * from `lib` where type = 'bk' and refid = ? and moder='1' order by `time` desc LIMIT " . $start . "," . $kmess, array ($id));
                $i = 0;
                while ($bk1 = $bk->fetch()) {
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    $vr = $bk1['time'] + $set_user['sdvig'] * 3600;
                    $vr = date("Y-m-d H:i", $vr);
                    echo '<b><a href="index.php?id=' . $bk1['id'] . '">' . htmlentities($bk1['name'], ENT_QUOTES, 'UTF-8') . '</a></b><br/>';
                    echo htmlentities($bk1['announce'], ENT_QUOTES, 'UTF-8') . '<br />';
                    echo '发布者：' . $bk1['avtor'] . ' (' . $vr . ')<br />';
                    echo '阅读次数：' . $bk1['count'] . '</div>';
                    ++$i;
                }
                echo '<div class="phdr">文章总数：' . $totalbk . '</div>';
            }
            else {
                $total = 0;
            }
            echo '<p>';
            if ($total > $kmess) {
                echo '<p>' . pagenav('index.php?id=' . $id . '&amp;', $start, $total, $kmess) . '</p>';
                echo '<p><form action="index.php" method="get"><input type="hidden" name="id" value="' . $id . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
            }
            if (($rights == 5 || $rights >= 6) && $id != 0) {
                $ct = db_query("select `id` from `lib` where type='cat' and refid=?", array ($id));
                $ct1 = $ct->rowCount();
                if ($ct1 == 0) {
                    echo "<a href='index.php?act=del&amp;id=" . $id . "'>删除分类</a><br/>";
                }
                echo "<a href='index.php?act=edit&amp;id=" . $id . "'>编辑分类</a><br/>";
            }
            if (($rights == 5 || $rights >= 6) && (($zag['ip'] ?? null) == 1 || $id == 0)) {
                echo "<a href='index.php?act=mkcat&amp;id=" . $id . "'>创建分类</a><br/>";
            }
            if (($zag['ip'] ?? null) == 0 && $id != 0) {
                if (($rights == 5 || $rights >= 6) || (!empty ($zag['soft']) && !empty ($_SESSION['uid']))) {
                    echo "<a href='index.php?act=write&amp;id=" . $id . "'>撰写文章</a><br/>";
                }
                if ($rights == 5 || $rights >= 6) {
                    echo "<a href='index.php?act=load&amp;id=" . $id . "'>上传文章</a><br/>";
                }
            }
            if ($id != 0) {
                $dnam = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($id));
                $dnam1 = $dnam->fetch();
                $dnam2 = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($dnam1['refid']));
                $dnam3 = $dnam2->fetch();
                $catname = $dnam3['text'] ?? '';

                $nadir = $dnam1['refid'];
                while ($nadir != "0") {
                    echo "&#187;<a href='index.php?id=" . $nadir . "'>$catname</a><br/>";
                    $dnamm = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($nadir));
                    $dnamm1 = $dnamm->fetch();
                    if (!$dnamm1)
                        break;
                    $dnamm2 = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($dnamm1['refid']));
                    $dnamm3 = $dnamm2->fetch();
                    $nadir = $dnamm1['refid'];
                    $catname = $dnamm3['text'] ?? null;
                }
                echo "&#187;<a href='index.php?'>返回文库</a><br/>";
            }
            else {
                echo "<a href='index.php?act=symb'>设置</a><br/>";
                echo "<form action='?act=search' method='post'>";
                echo
                "搜索文章：<br/><input type='text' name='srh' value=''/><br/>搜索方式：<br/><select name='mod'><option value='1'>按标题</option><option value='2'>按正文</option></select><br/>";
                echo "<input type='submit' value='搜索'/></form><br/>";
            }
            echo '</p>';
            break;

        case 'bk' :
            if (!empty ($_SESSION['symb'])) {
                $simvol = $_SESSION['symb'];
            }
            else {
                $simvol = 2000;
            }
            if (($_SESSION['lib'] ?? null) != $id) {
                $_SESSION['lib'] = $id;
                $libcount = intval($zag['count']) + 1;
                db_query("UPDATE `lib` SET  `count` = ? WHERE `id` = ?", array ($libcount, $id));
            }
            echo '<p><b>' . htmlentities($zag['name'], ENT_QUOTES, 'UTF-8') . '</b></p>';
            $tx = $zag['text'];
            $tx_len = mb_strlen($tx);
            $simvol = max(1, intval($simvol));
            if (isset ($_GET['page'])) {
                $page = abs(intval($_GET['page']));
                if ($page == 0)
                    $page = 1;
                $start = $page - 1;
            }
            else {
                $page = $start + 1;
            }
            if ($tx_len > $simvol) {
                $strings = array();
                $pages = 0;
                $t_si = 0;
                while ($t_si < $tx_len) {
                    $string = mb_substr($tx, $t_si, $simvol);
                    $chunk_len = mb_strlen($string);
                    if ($t_si + $chunk_len < $tx_len) {
                        $t_ki = mb_strrpos($string, "\n", intdiv($simvol, 2)) ?: mb_strrpos($string, " ");
                        if ($t_ki !== false && $t_ki > 0) {
                            $string = mb_substr($string, 0, $t_ki);
                            $step = $t_ki + 1;
                        }
                        else {
                            $step = $chunk_len;
                        }
                    }
                    else {
                        $step = $chunk_len;
                    }
                    if ($step <= 0) {
                        break;
                    }
                    $pages++;
                    $strings[$pages] = $string;
                    $t_si += $step;
                }
                if ($page > $pages) {
                    $page = $pages;
                    $start = $page - 1;
                }
                $page_text = $strings[$page];
            }
            else {
                $pages = 1;
                $page_text = $tx;
            }
            $page_text = htmlentities($page_text, ENT_QUOTES, 'UTF-8');
            echo '<p>' . nl2br($page_text) . '</p>';
            echo '<hr /><p>';
            if ($pages > 1) {
                echo '<p>' . pagenav('index.php?id=' . $id . '&amp;', $start, $pages, 1) . '</p>';
                echo '<p><form action="index.php" method="get"><input type="hidden" name="id" value="' . $id . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
            }
            if ($rights == 5 || $rights >= 6) {
                echo '<p><a href="index.php?act=edit&amp;id=' . $id . '">编辑</a><br/>';
                echo '<a href="index.php?act=del&amp;id=' . $id . '">删除文章</a></p>';
            }
            if ($set['mod_lib_comm'] || $rights >= 7) {
                $km = db_query("select `id` from `lib` where type = 'komm' and refid = ?", array ($id));
                $km1 = $km->rowCount();
                echo "<a href='index.php?act=komm&amp;id=" . $id . "'>评论</a>($km1)<br />";
            }
            echo '<a href="index.php?act=java&amp;id=' . $id . '">下载 Java 电子书</a><br /><br />';
            $dnam = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($zag['refid']));
            $dnam1 = $dnam->fetch();
            $catname = $dnam1 ? $dnam1['text'] : '';
            $nadir = $zag['refid'];
            while ($nadir != "0") {
                echo "&#187;<a href='index.php?id=" . $nadir . "'>$catname</a><br/>";
                $dnamm = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($nadir));
                $dnamm1 = $dnamm->fetch();
                if (!$dnamm1)
                    break;
                $dnamm2 = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($dnamm1['refid']));
                $dnamm3 = $dnamm2->fetch();
                $nadir = $dnamm1['refid'];
                $catname = $dnamm3['text'] ?? null;
            }
            echo "&#187;<a href='index.php?'>返回文库</a></p>";
            break;

        default :
            header("location: index.php");
            break;
    }
}

require_once ('../incfiles/end.php');

?>