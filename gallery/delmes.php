<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights >= 6) {
    if ($_GET['id'] == "") {
        echo "Ошибка<br/><a href='index.php'>В галерею</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval($_GET['id']);
    $typ = db_query("select * from `gallery` where id=?", array ($id));
    $ms = $typ->fetch();
    if (($ms['type'] ?? null) != "km") {
        echo "Ошибка<br/><a href='index.php'>В галерею</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    db_query("delete from `gallery` where `id`=?", array ($id));
    header("location: index.php?act=komm&id=$ms[refid]");
}
else {
    echo "Нет доступа!<br/><a href='index.php'>В галерею</a><br/>";
}

?>