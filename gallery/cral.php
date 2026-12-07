<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights >= 6) {
    if (empty ($_GET['id'])) {
        echo "错误！<br/><a href='index.php'>返回相册</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    $id = intval($_GET['id']);
    $type = db_query("select * from `gallery` where id=?", array ($id));
    $ms = $type->fetch();
    if (($ms['type'] ?? null) != "rz") {
        echo "错误！<br/><a href='index.php'>返回相册</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }

    if (isset ($_POST['submit'])) {
        $text = check($_POST['text']);
        db_query("insert into `gallery` values(0,?,?,'al','',?,'','','','')", array ($id, $realtime, $text));
        header("location: index.php?id=$id");
    }
    else {
        echo "在版块中添加相册 $ms[text].<br/><form action='index.php?act=cral&amp;id=" . $id .
        "' method='post'>输入名称：<br/><input type='text' name='text'/><br/><input type='submit' name='submit' value='Ok!'/></form><br/><a href='index.php?id=" . $id . "'>返回版块</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>