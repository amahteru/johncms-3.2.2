<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 3 || $rights >= 6) {
    if (empty ($_GET['id'])) {
        require_once ("../incfiles/head.php");
        echo "错误！<br/><a href='?'>返回论坛</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    $req = db_query("SELECT COUNT(*) FROM `forum` WHERE `id` = ? AND `type` = 't'", array ($id));
    if ($req->fetchColumn() > 0) {
        if (csrf_check())
            db_query("UPDATE `forum` SET  `vip` = ? WHERE `id` = ?", array (isset ($_GET['vip']) ? '1' : '0', $id));
        header('Location: index.php?id=' . $id);
    }
    else {
        require_once ("../incfiles/head.php");
        echo '<p>错误！<br/><a href="index.php">返回</a></p>';
        require_once ("../incfiles/end.php");
        exit;
    }
}

?>