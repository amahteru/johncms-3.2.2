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

defined('_IN_JOHNCMS') or die('禁止直接访问');

if ($rights == 3 || $rights >= 6) {
    if (empty ($_GET['id'])) {
        require_once ("../incfiles/head.php");
        echo "错误！<br/><a href='?'>返回论坛</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    $req = db_query("SELECT * FROM `forum` WHERE `id` = ?", array ($id));
    $res = $req->fetch();
    if (($res['type'] ?? null) != 't') {
        require_once ("../incfiles/head.php");
        echo "错误！<br/><a href='?'>返回论坛</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    $topic_close = $res['close'];
    if (isset ($_GET['yes']) && $rights == 9 && csrf_check()) {
        $req1 = db_query("SELECT * FROM `cms_forum_files` WHERE `topic` = ?", array ($id));
        if ($req1->rowCount()) {
            while ($res1 = $req1->fetch()) {
                unlink('files/' . $res1['filename']);
            }
            db_query("DELETE FROM `cms_forum_files` WHERE `topic` = ?", array ($id));
            db_query("OPTIMIZE TABLE `cms_forum_files`");
        }
        db_query("DELETE FROM `forum` WHERE `refid` = ?", array ($id));
        db_query("DELETE FROM `forum_vote` WHERE `topic` = ?", array ($id));
        db_query("DELETE FROM `forum_vote_us` WHERE `topic` = ?", array ($id));
        db_query("DELETE FROM `cms_forum_rdm` WHERE `topic_id` = ?", array ($id));
        db_query("DELETE FROM `forum` WHERE `id`=?", array ($id));
        header('Location: ?id=' . $res['refid']);
    }
    elseif ((isset ($_GET['hid']) || isset ($_GET['yes']) && $rights < 9) && csrf_check()) {
        db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? LIMIT 1", array ($login, $id));
        $req1 = db_query("SELECT * FROM `cms_forum_files` WHERE `topic` = ?", array ($id));
        if ($req1->rowCount() > 0) {
            while ($res1 = $req1->fetch()) {
                db_query("UPDATE `cms_forum_files` SET `del` = '1' WHERE `id` = ?", array ($res1['id']));
            }
        }
        header('Location: ?id=' . $res['refid']);
    }

    require_once ("../incfiles/head.php");
    echo '<div class="phdr"><b>论坛：</b>删除主题</div>';
    echo '<div class="rmenu"><p>您确定要删除吗？';
    echo '</p><p><a href="index.php?id=' . $id . '">不删除</a> | <a href="index.php?act=deltema&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">删除</a>';
    if ($rights == 9 && $topic_close != 1)
        echo ' | <a href="index.php?act=deltema&amp;id=' . $id . '&amp;hid&amp;token=' . csrf_token() . '">隐藏</a>';
    echo '</p></div>';
    echo '<div class="phdr">&nbsp;</div>';
}
else {
    require_once ("../incfiles/head.php");
    echo '<p>无权访问！</p>';
}

?>