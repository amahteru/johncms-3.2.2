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

defined('_IN_JOHNCMS') or die('Error: restricted access');
if ($user_id) {
    $topic = db_query("SELECT COUNT(*) FROM `forum` WHERE `type`='t' AND `id`=? AND `edit` != '1'", array ($id))->fetchColumn();
    $vote = abs(intval($_POST['vote']));
    $topic_vote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='2' AND `id`=? AND `topic`=?", array ($vote, $id))->fetchColumn();
    $vote_user = db_query("SELECT COUNT(*) FROM `forum_vote_us` WHERE `user`=? AND `topic`=?", array ($user_id, $id))->fetchColumn();
    require_once ("../incfiles/head.php");
    if ($topic_vote == 0 || $vote_user > 0 || $topic == 0) {
        echo 'Ошибка голосования <br /> <a href="' . htmlspecialchars(getenv("HTTP_REFERER")) . '">назад</a>';
        require_once ("../incfiles/end.php");
        exit;
    }
    db_query("INSERT INTO `forum_vote_us` SET `topic`=?, `user`=?, `vote`=?", array ($id, $user_id, $vote));
    db_query("UPDATE `forum_vote` SET `count` = count + 1 WHERE id = ?", array ($vote));
    db_query("UPDATE `forum_vote` SET `count` = count + 1 WHERE topic = ? AND `type` = '1'", array ($id));
    echo 'Ваш голос принят <br /> <a href="' . htmlspecialchars(getenv("HTTP_REFERER")) . '">назад</a>';
}
else {
    echo 'Вы не авторизованны';
}

?>