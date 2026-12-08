<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 3 || $rights >= 6) {
    require_once ("../incfiles/head.php");
    if (isset ($_GET['yes']) && csrf_check() && !empty ($_SESSION['dc'])) {
        $dc = $_SESSION['dc'];
        $prd = $_SESSION['prd'];
        foreach ($dc as $delid) {
            $delid = intval($delid);
            $st = db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? AND `type` = 'm'
                AND COALESCE((SELECT `rights` FROM `users` WHERE `users`.`id` = `forum`.`user_id`), 0) <= ?", array ($login, $delid, $rights));
            if ($st->rowCount())
                db_query("UPDATE `cms_forum_files` SET `del` = '1' WHERE `post` = ?", array ($delid));
        }
        echo "所选帖子已删除<br/><a href='" . $prd . "'>返回</a><br/>";
    }
    else {
        if (empty ($_POST['delch'])) {
            echo '<p>您未选择要删除的帖子<br/><a href="' . htmlspecialchars(getenv("HTTP_REFERER")) . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        foreach ($_POST['delch'] as $v) {
            $dc[] = intval($v);
        }
        $_SESSION['dc'] = $dc;
        $_SESSION['prd'] = htmlspecialchars(getenv("HTTP_REFERER"));
        echo '<p>您确定要删除所选帖子吗？<br/><a href="index.php?act=massdel&amp;yes&amp;token=' . csrf_token() . '">是</a> | <a href="' . htmlspecialchars(getenv("HTTP_REFERER")) . '">否</a></p>';
    }
}

?>