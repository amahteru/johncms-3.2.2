<?php

define('_IN_JOHNCMS', 1);

require_once ("../incfiles/core.php");

$req = db_query("SELECT * FROM `cms_ads` WHERE `id` = ? LIMIT 1", array ($id));
if ($req->rowCount()) {
    $res = $req->fetch();
    $count_link = $res['count'] + 1;
    db_query("UPDATE `cms_ads` SET `count` = ?  WHERE `id` = ?", array ($count_link, $id));
    header('Location: ' . $res['link']);
}
else {
    header("Location: $home");
}

?>
