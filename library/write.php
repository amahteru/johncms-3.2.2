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

defined('_IN_JOHNCMS') or die('禁止直接访问');

if (!isset ($_GET['id']) || $_GET['id'] === "") {
    echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}

$old = ($rights > 0) ? 5 : 60;
if ($user_id && $datauser['lastpost'] > ($realtime - $old)) {
    require_once ("../incfiles/head.php");
    echo '<p><b>防灌水限制！</b><br />您不能如此频繁地发布内容<br/>间隔限制为 ' . $old . ' 秒<br/><br/><a href ="index.php?id=' . $id . '">返回</a></p>';
    require_once ("../incfiles/end.php");
    exit;
}

$typ = db_query("select * from `lib` where id=?", array ($id));
$ms = $typ->fetch();
if ($id != 0 && (!$ms || $ms['type'] != "cat")) {
    echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
if (empty ($ms['ip'])) {
    if (($rights == 5 || $rights >= 6) || (!empty ($ms['soft']) && $user_id && empty($ban['1']) && empty($ban['15']))) {
        if (isset ($_POST['submit'])) {
            if (empty ($_POST['name'])) {
                echo "您未输入标题！<br/><a href='index.php?act=write&amp;id=" . $id . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            if (empty ($_POST['text'])) {
                echo "您未输入正文！<br/><a href='index.php?act=write&amp;id=" . $id . "'>重试</a><br/>";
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
			`moder` = ?", array ($id, $realtime, mb_substr(trim($_POST['name']), 0, 50), $anons, $text, $login, $ipp, $agn, $md));
            $cid = $db->lastInsertId();
            if ($md == 1) {
                echo '<p>文章已添加</p>';
            }
            else {
                echo
                '<p>文章已添加<br/>感谢您的投稿。</p><p>经版主审核后，您的文章将发布在文库中。</p>';
            }
            db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
            echo '<p><a href="index.php?id=' . $cid . '">查看文章</a></p>';
        }
        else {
            echo '添加文章<br/><form action="index.php?act=write&amp;id=' . $id . '" method="post">';
            echo '输入标题（最多 50 字符）：<br/><input type="text" name="name" maxlength="50"/><br/>';
            echo '摘要（最多 100 字符）：<br/><input type="text" name="anons"/><br/>';
            echo '输入正文：<br/><textarea name="text" cols="20" rows="5"></textarea><br/>';
            echo '<input type="submit" name="submit" value="确定"/><br/>';
            echo '</form><a href ="index.php?id=' . $id . '">返回</a><br/>';
        }
    }
    else {
        header("location: index.php");
    }
}
else {
    echo "该分类用于存放子分类，不能添加文章<br/>";
}
echo "<a href='index.php?'>返回文库</a><br/>";

?>