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
    if (empty ($_GET['id'])) {
        require_once ("../incfiles/head.php");
        echo "Ошибка!<br/><a href='?'>В форум</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    // Проверяем, существует ли тема
    $req = db_query("SELECT * FROM `forum` WHERE `id` = ?", array ($id));
    $res = $req->fetch();
    if (($res['type'] ?? null) != 't') {
        require_once ("../incfiles/head.php");
        echo "Ошибка!<br/><a href='?'>В форум</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    if (isset ($_GET['yes']) && $rights == 9) {
        // Удаляем прикрепленные файлы
        $req1 = db_query("SELECT * FROM `cms_forum_files` WHERE `topic` = ?", array ($id));
        if ($req1->rowCount()) {
            while ($res1 = $req1->fetch()) {
                unlink('files/' . $res1['filename']);
            }
            db_query("DELETE FROM `cms_forum_files` WHERE `topic` = ?", array ($id));
            db_query("OPTIMIZE TABLE `cms_forum_files`");
        }
        // Удаляем посты топика
        db_query("DELETE FROM `forum` WHERE `refid` = ?", array ($id));
        // Удаляем топик
        db_query("DELETE FROM `forum` WHERE `id`=?", array ($id));
        header('Location: ?id=' . $res['refid']);
    }
    elseif (isset ($_GET['hid']) || isset ($_GET['yes']) && $rights < 9) {
        // Скрываем топик
        db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? LIMIT 1", array ($login, $id));
        // Скрываем прикрепленные файлы
        $req1 = db_query("SELECT * FROM `cms_forum_files` WHERE `topic` = ?", array ($id));
        if ($req1->rowCount() > 0) {
            while ($res1 = $req1->fetch()) {
                db_query("UPDATE `cms_forum_files` SET `del` = '1' WHERE `id` = ?", array ($res1['id']));
            }
        }
        header('Location: ?id=' . $res['refid']);
    }

    require_once ("../incfiles/head.php");
    echo '<div class="phdr"><b>Форум:</b> удалить тему</div>';
    echo '<div class="rmenu"><p>Вы действительно хотите удалить?';
    echo '</p><p><a href="index.php?id=' . $id . '">Не удалять</a> | <a href="index.php?act=deltema&amp;id=' . $id . '&amp;yes">Удалить</a>';
    if ($rights == 9 && $res['close'] != 1)
        echo ' | <a href="index.php?act=deltema&amp;id=' . $id . '&amp;hid">Скрыть</a>';
    echo '</p></div>';
    echo '<div class="phdr">&nbsp;</div>';
}
else {
    echo '<p>Доступ закрыт!!!</p>';
}

?>