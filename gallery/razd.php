<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights >= 6) {
    if (isset ($_POST['submit'])) {
        $user = intval($_POST['user'] ?? null);
        $text = check($_POST['text']);
        db_query("insert into `gallery` values(0,'0',?,'rz','',?,'',?,'','')", array ($realtime, $text, $user));
        header("location: index.php");
    }
    else {
        echo
        "添加分类。<br/><form action='index.php?act=razd' method='post'>请输入名称：<br/><input type='text' name='text'/><br/><input type='checkbox' name='user' value='1'/>用于用户个人相册<br/><input type='submit' name='submit' value='确定'/></form><br/><a href='index.php'>返回相册</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>