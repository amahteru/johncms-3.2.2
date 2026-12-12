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
// Модуль голосований от FlySelf
*/

defined('_IN_JOHNCMS') or die('禁止直接访问');
require_once ("../incfiles/head.php");
if ($user_id) {
    $topic = db_query("SELECT COUNT(*) FROM `forum` WHERE `type`='t' AND `id`=? AND `edit` != '1' AND `close` != '1'", array ($id))->fetchColumn();
    $vote = abs(intval($_POST['vote'] ?? 0));
    $topic_vote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='2' AND `id`=? AND `topic`=?", array ($vote, $id))->fetchColumn();
    $vote_user = db_query("SELECT COUNT(*) FROM `forum_vote_us` WHERE `user`=? AND `topic`=?", array ($user_id, $id))->fetchColumn();
    if ($topic_vote == 0 || $vote_user > 0 || $topic == 0 || !empty($ban['1']) || !empty($ban['11'])) {
        echo '投票出错<br /> <a href="' . htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8') . '">返回</a>';
        require_once ("../incfiles/end.php");
        exit;
    }
    db_query("INSERT INTO `forum_vote_us` SET `topic`=?, `user`=?, `vote`=?", array ($id, $user_id, $vote));
    db_query("UPDATE `forum_vote` SET `count` = count + 1 WHERE id = ?", array ($vote));
    db_query("UPDATE `forum_vote` SET `count` = count + 1 WHERE topic = ? AND `type` = '1'", array ($id));
    echo '您的投票已提交<br /> <a href="' . htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8') . '">返回</a>';
}
else {
    echo '您尚未登录';
}

?>