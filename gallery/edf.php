<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights >= 6) {
    if ($_GET['id'] == "") {
        echo "错误<br/><a href='index.php'>返回相册</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval(trim($_GET['id']));
    $typ = db_query("select * from `gallery` where id=?", array ($id));
    $ms = $typ->fetch();
    if (($ms['type'] ?? null) != "ft") {
        echo "错误<br/><a href='index.php'>返回相册</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if (isset ($_POST['submit'])) {
        $text = check($_POST['text']);
        db_query("update `gallery` set text=? where id=?", array ($text, $id));
        header("location: index.php?id=$ms[refid]");
    }
    else {
        echo "编辑说明<br/><form action='index.php?act=edf&amp;id=" . $id . "' method='post'><input type='text' name='text' value='" . $ms['text'] .
        "'/><br/><input type='submit' name='submit' value='Ok!'/></form><br/><a href='index.php?id=" . $ms['refid'] . "'>返回</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>