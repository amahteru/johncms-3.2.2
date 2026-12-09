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
    $topic_vote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='1' AND `topic`=?", array ($id))->fetchColumn();
    require_once ("../incfiles/head.php");
    if ($topic_vote == 0) {
        echo '删除投票出错<br /> <a href="' . htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8') . '">返回</a>';
        require_once ("../incfiles/end.php");
        exit;
    }
    if (isset ($_GET['yes']) && csrf_check()) {
        db_query("DELETE FROM `forum_vote` WHERE `topic` = ?", array ($id));
        db_query("DELETE FROM `forum_vote_us` WHERE `topic` = ?", array ($id));
        db_query("UPDATE `forum` SET  `realid` = '0'  WHERE `id` = ?", array ($id));
        echo '投票已删除<br /><a href="index.php?id=' . $id . '">继续</a>';
    }
    else {
        echo '<p>您确定要删除此投票吗？</p>';
        echo '<p><a href="?act=delvote&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">删除</a><br />';
        echo '<a href="' . htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8') . '">取消</a></p>';
    }
}
else {
    header('location: ../index.php?err');
}

?>