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
        "Добавление раздела.<br/><form action='index.php?act=razd' method='post'>Введите название:<br/><input type='text' name='text'/><br/><input type='checkbox' name='user' value='1'/>Для альбомов юзеров<br/><input type='submit' name='submit' value='Ok!'/></form><br/><a href='index.php'>В галерею</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>