<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 5 || $rights >= 6) {
    if ($_GET['id'] == "") {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval($_GET['id']);
    $typ = db_query("select * from `lib` where id=?", array ($id));
    $ms = $typ->fetch();
    if ($id != 0 && ($ms['type'] == "bk" || $ms['type'] == "komm")) {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if (isset ($_POST['submit'])) {
        if (empty ($_POST['text'])) {
            echo "您没有输入标题！<br/><a href='index.php?act=mkcat&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        $text = check($_POST['text']);
        $user = intval($_POST['user'] ?? null);
        $typs = intval($_POST['typs']);
        db_query("INSERT INTO `lib` (
				refid,
				time,
				type,
				text,
				ip,
				soft
				) VALUES(
				?,
				?,
				'cat',
				?,
				?,
				?)", array ($id, $realtime, $text, $typs, $user));
        $cid = $db->lastInsertId();
        echo "分类已创建<br/><a href='index.php?id=" . $cid . "'>返回分类</a><br/>";
    }
    else {
        echo "添加分类<br/><form action='index.php?act=mkcat&amp;id=" . $id .
        "' method='post'>输入名称：<br/><input type='text' name='text'/><br/>分类类型（存放文章或子分类）<br/><select name='typs'><option value='1'>分类</option><option value='0'>文章</option></select><hr/><input type='checkbox' name='user' value='1'/>如果类型为文章，是否允许用户添加自己的文章？<hr/><input type='submit' name='submit' value='Ok!'/><br/></form><a href ='index.php?id="
        . $id . "'>返回</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>