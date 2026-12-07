<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($_GET['id'] == "") {
    echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}

$old = ($rights > 0) ? 5 : 60;
if ($datauser['lastpost'] > ($realtime - $old)) {
    require_once ("../incfiles/head.php");
    echo '<p><b>防刷屏！</b><br />您发言过于频繁<br/>间隔 ' . $old . ' 秒<br/><br/><a href ="index.php?id=' . $id . '">返回</a></p>';
    require_once ("../incfiles/end.php");
    exit;
}

$typ = db_query("select * from `lib` where id=?", array ($id));
$ms = $typ->fetch();
if ($id != 0 && $ms['type'] != "cat") {
    echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
if ($ms['ip'] == 0) {
    if (($rights == 5 || $rights >= 6) || ($ms['soft'] == 1 && !empty ($_SESSION['uid']))) {
        if (isset ($_POST['submit'])) {
            if (empty ($_POST['name'])) {
                echo "您没有输入标题！<br/><a href='index.php?act=write&amp;id=" . $id . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            if (empty ($_POST['text'])) {
                echo "您没有输入正文！<br/><a href='index.php?act=write&amp;id=" . $id . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            $text = trim($_POST['text']);
            if (!empty ($_POST['anons'])) {
                $anons = mb_substr(trim($_POST['anons']), 0, 100);
            }
            else {
                $anons = mb_substr($text, 0, 100);
            }
            if ($rights == 5 || $rights >= 6) {
                $md = 1;
            }
            else {
                $md = 0;
            }
            db_query("INSERT INTO `lib` SET
			`refid` = ?,
			`time` = ?,
			`type` = 'bk',
			`name` = ?,
			`announce` = ?,
			`text` = ?,
			`avtor` = ?,
			`ip` = ?,
			`soft` = ?,
			`moder` = ?", array ($id, $realtime, mb_substr(trim($_POST['name']), 0, 100), $anons, $text, $login, $ipl, $agn, $md));
            $cid = $db->lastInsertId();
            if ($md == 1) {
                echo '<p>文章已添加</p>';
            }
            else {
                echo
                '<p>文章已添加<br/>感谢您的投稿。</p><p>经版主审核后，您的文章将在文库中发布。</p>';
            }
            db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
            echo '<p><a href="index.php?id=' . $cid . '">返回文章</a></p>';
        }
        else {
            echo '添加文章<br/><form action="index.php?act=write&amp;id=' . $id . '" method="post">';
            echo '输入标题(max. 100):<br/><input type="text" name="name"/><br/>';
            echo '摘要(max. 100):<br/><input type="text" name="anons"/><br/>';
            echo '输入正文：<br/><textarea name="text" cols="20" rows="5"></textarea><br/>';
            echo '<input type="submit" name="submit" value="Ok!"/><br/>';
            echo '</form><a href ="index.php?id=' . $id . '">返回</a><br/>';
        }
    }
    else {
        header("location: index.php");
    }
}
else {
    echo "这个分类不是用来放文章的，而是用来放子分类的<br/>";
}
echo "<a href='index.php?'>返回文库</a><br/>";

?>