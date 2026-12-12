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
if ($rights == 3 || $rights >= 6) {
    $topic_vote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='1' AND `topic`=?", array ($id))->fetchColumn();
    require_once ("../incfiles/head.php");
    if ($topic_vote == 0) {
        echo '错误！<br /> <a href="' . htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8') . '">返回</a>';
        require_once ("../incfiles/end.php");
        exit;
    }
    if (isset ($_GET['delvote']) && !empty ($_GET['vote'])) {
        $vote = abs(intval($_GET['vote']));
        $totalvote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='2' AND `id`=? AND `topic` = ?", array ($vote, $id))->fetchColumn();
        $countvote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='2' AND `topic`=?", array ($id))->fetchColumn();
        if ($countvote <= 2) {
            header('location: ?act=editvote&id=' . $id . '');
            exit;
        }
        if ($totalvote != 0) {
            if (isset ($_GET['yes']) && csrf_check()) {
                db_query("DELETE FROM `forum_vote` WHERE `id` = ?", array ($vote));
                $countus = db_query("SELECT COUNT(*) FROM `forum_vote_us` WHERE `vote` = ? AND `topic`=?", array ($vote, $id))->fetchColumn();
                $topic_vote = db_query("SELECT `count` FROM `forum_vote` WHERE `type`='1' AND `topic`=? LIMIT 1", array ($id))->fetch();
                $totalcount = $topic_vote['count'] - $countus;
                db_query("UPDATE `forum_vote` SET  `count`=?   WHERE `type` = '1' AND `topic` = ?", array ($totalcount, $id));
                db_query("DELETE FROM `forum_vote_us` WHERE `vote` = ?", array ($vote));
                header('location: ?act=editvote&id=' . $id . '');
            }
            else {
                echo '<p>您确定要删除此选项吗？</p>';
                echo '<p><a href="index.php?act=editvote&amp;id=' . $id . '&amp;vote=' . $vote . '&amp;delvote&amp;yes&amp;token=' . csrf_token() . '">删除</a><br />';
                echo '<a href="' . htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8') . '">取消</a></p>';
            }
        }
        else {
            header('location: ?act=editvote&id=' . $id . '');
        }
    }
    else
        if (isset ($_POST['submit'])) {
            $vote_name = mb_substr(trim($_POST['name_vote'] ?? ''), 0, 50);
            if (!empty ($vote_name))
                db_query("UPDATE `forum_vote` SET  `name`=?  WHERE `topic` = ? AND `type` = '1'", array ($vote_name, $id));
            $vote_result = db_query("SELECT `id` FROM `forum_vote` WHERE `type`='2' AND `topic`=?", array ($id));
            while ($vote = $vote_result->fetch()) {
                if (!empty ($_POST[$vote['id'] . 'vote'])) {
                    $text = mb_substr(trim($_POST[$vote['id'] . 'vote']), 0, 30);
                    db_query("UPDATE `forum_vote` SET  `name`=?  WHERE `id` = ?", array ($text, $vote['id']));
                }
            }
            $countvote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='2' AND `topic`=?", array ($id))->fetchColumn();
            for ($vote = $countvote; $vote < 8; $vote++) {
                if (!empty ($_POST[$vote])) {
                    $text = mb_substr(trim($_POST[$vote]), 0, 30);
                    db_query("INSERT INTO `forum_vote` SET `name`=?,  `type` = '2', `topic`=?", array ($text, $id));
                }
            }
            echo '投票已修改<br /><a href="?id=' . $id . '">继续</a>';
        }
        else {
            $countvote = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type`='2' AND `topic`=?", array ($id))->fetchColumn();
            $topic_vote = db_query("SELECT `name` FROM `forum_vote` WHERE `type`='1' AND `topic`=? LIMIT 1", array ($id))->fetch();
            echo '<form action="index.php?act=editvote&amp;id=' . $id . '" method="post">';
            echo '<br />投票问题（最多 50 字）：<br/><input type="text" size="20" maxlength="50" name="name_vote" value="' . htmlentities($topic_vote['name'], ENT_QUOTES, 'UTF-8') . '"/><br/>';
            $vote_result = db_query("SELECT `id`, `name` FROM `forum_vote` WHERE `type`='2' AND `topic`=?", array ($id));
            for ($i = 0; $vote = $vote_result->fetch(); ++$i) {
                echo '选项 ' . ($i + 1) . '（最多 30 字）：<br/><input type="text" maxlength="30" name="' . $vote['id'] . 'vote" value="' . htmlentities($vote['name'], ENT_QUOTES, 'UTF-8') . '"/>';
                if ($countvote > 2)
                    echo '[<a href="index.php?act=editvote&amp;id=' . $id . '&amp;vote=' . $vote['id'] . '&amp;delvote">删除</a>]';
                echo '<br/>';
            }
            for ($vote = $i; $vote < 8; $vote++) {
                echo '选项 ' . ($vote + 1) . '（最多 30 字）：<br/><input type="text" maxlength="30" name="' . $vote . '"/><br/>';
            }
            echo '<p><input type="submit" name="submit" value="发送"/></p></form>';
            echo '<a href="?id=' . $id . '">返回主题</a>';
    }
}
else {
    header('location: ../index.php?err');
}

?>