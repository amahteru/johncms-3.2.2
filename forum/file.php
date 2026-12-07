<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

$error = false;
if ($id) {
    $req = db_query("SELECT * FROM `cms_forum_files` WHERE `id` = ? LIMIT 1", array ($id));
    if ($req->rowCount() > 0) {
        $res = $req->fetch();
        if (file_exists('./files/' . $res['filename'])) {
            $dlcount = $res['dlcount'] + 1;
            db_query("UPDATE `cms_forum_files` SET  `dlcount` = ? WHERE `id` = ?", array ($dlcount, $id));
            header('location: ./files/' . $res['filename']);
        }
        else {
            $error = 'Файла не существует';
        }
    }
    else {
        $error = 'Файла не существует';
    }
    if ($error) {
        require_once ("../incfiles/head.php");
        echo '<p><b>ОШИБКА!</b><br/>' . $error . '<a href="index.php">В форум</a></p>';
        require_once ("../incfiles/end.php");
        exit;
    }
}
else {
    header('location: index.php');
}

?>