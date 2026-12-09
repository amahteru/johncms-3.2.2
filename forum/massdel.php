<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                             Content Management System              //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@gazenwagen.com                  //
// Олег Касьянов aka AlkatraZ          alkatraz@gazenwagen.com                //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 3 || $rights >= 6) {
    require_once ("../incfiles/head.php");
    if (isset ($_GET['yes']) && csrf_check() && !empty ($_SESSION['forum_dc'])) {
        $dc = $_SESSION['forum_dc'];
        $prd = $_SESSION['forum_prd'] ?? 'index.php';
        unset($_SESSION['forum_dc'], $_SESSION['forum_prd']);
        foreach ($dc as $delid) {
            $delid = intval($delid);
            $st = db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? AND `type` = 'm'
                AND COALESCE((SELECT `rights` FROM `users` WHERE `users`.`id` = `forum`.`user_id`), 0) <= ?", array ($login, $delid, $rights));
            if ($st->rowCount())
                db_query("UPDATE `cms_forum_files` SET `del` = '1' WHERE `post` = ?", array ($delid));
        }
        echo "所选帖子已删除<br/><a href='" . htmlspecialchars($prd, ENT_QUOTES, 'UTF-8') . "'>返回</a><br/>";
    }
    else {
        $ref = (string) getenv("HTTP_REFERER");
        if (empty ($_POST['delch']) || !is_array($_POST['delch'])) {
            echo '<p>您未选择要删除的帖子<br/><a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        $dc = array();
        foreach ($_POST['delch'] as $v) {
            $dc[] = intval($v);
        }
        $_SESSION['forum_dc'] = $dc;
        $_SESSION['forum_prd'] = $ref;
        echo '<p>您确定要删除所选帖子吗？<br/><a href="index.php?act=massdel&amp;yes&amp;token=' . csrf_token() . '">是</a> | <a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">否</a></p>';
    }
}

?>