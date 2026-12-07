<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights != 9)
    die('Error: restricted access');

$error = false;
if ($id && $id != $user_id) {
    $req = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
    if ($req->rowCount()) {
        $user = $req->fetch();
        if ($user['rights'] > $datauser['rights'])
            $error = 'Вы не можете удалять старшего Вас по должности';
        if ($user['immunity'])
            $error = 'Данный пользователь имеет иммунитет.';
    }
    else {
        $error = 'Такого пользователя не существует';
    }
}
else {
    $error = 'Не указан пользователь';
}

if (!$error) {
    $req_a = db_query("SELECT * FROM `gallery` WHERE `type` = 'al' AND `user` = '1' AND `avtor` = ? LIMIT 1", array ($user['name']));
    if ($req_a->rowCount()) {
        $res_a = $req_a->fetch();
        $album = 1;
        $images_count = db_query("SELECT COUNT(*) FROM `gallery` WHERE `refid` = ? AND `type` = 'ft'", array ($res_a['id']))->fetchColumn();
    }
    else {
        $album = 0;
        $images_count = 0;
    }
    $comm_gal = db_query("SELECT COUNT(*) FROM `gallery` WHERE `avtor` = ? AND `type` = 'km'", array ($user['name']))->fetchColumn();
    $comm_lib = db_query("SELECT COUNT(*) FROM `lib` WHERE `avtor` = ? AND `type` = 'komm'", array ($user['name']))->fetchColumn();
    $comm_dl = db_query("SELECT COUNT(*) FROM `download` WHERE `avtor` = ? AND `type` = 'komm'", array ($user['name']))->fetchColumn();
    $comm_count = $comm_gal + $comm_lib + $comm_dl;
    $guest_count = db_query("SELECT COUNT(*) FROM `guest` WHERE `user_id` = ?", array ($user['id']))->fetchColumn();
    $forumt_count = db_query("SELECT COUNT(*) FROM `forum` WHERE `user_id` = ? AND `type` = 't' AND `close` != '1'", array ($user['id']))->fetchColumn();
    $forump_count = db_query("SELECT COUNT(*) FROM `forum` WHERE `user_id` = ? AND `type` = 'm'  AND `close` != '1'", array ($user['id']))->fetchColumn();
    echo '<div class="phdr"><a href="index.php"><b>Админ панель</b></a> | Удаление пользователя</div>';
    echo '<div class="rmenu"><p>' . show_user($user, 0, 1) . '</p></div>';
    switch ($mod) {
        case 'del' :
            if ($album && isset ($_POST['gallery'])) {
                if ($images_count) {
                    $req = db_query("SELECT COUNT(*) FROM `gallery` WHERE `refid` = ? AND `type` = 'ft'", array ($res_a['id']));
                    while ($res = $req->fetch()) {
                        if (file_exists('../gallery/foto/' . $res['name']))
                            unlink('../gallery/foto/' . $res['name']);
                    }
                }
                db_query("DELETE FROM `gallery` WHERE `refid` = ?", array ($res_a['id']));
                db_query("DELETE FROM `gallery` WHERE `id` = ?", array ($res_a['id']));
                db_query("OPTIMIZE TABLE `gallery`");
            }
            db_query("DELETE FROM `privat` WHERE `user` = ?", array ($user['name']));
            db_query("DELETE FROM `privat` WHERE `author` = ? AND `type` = 'out' AND `chit` = 'no'", array ($user['name']));
            db_query("OPTIMIZE TABLE `privat`");
            db_query("DELETE FROM `karma_users` WHERE `karma_user` = ?", array ($user['id']));
            if ($comm_count && isset ($_POST['comments'])) {
                if ($comm_gal) {
                    db_query("DELETE FROM `gallery` WHERE `avtor` = ? AND `type` = 'km'", array ($user['name']));
                    db_query("OPTIMIZE TABLE `gallery`");
                }
                if ($comm_lib) {
                    db_query("DELETE FROM `lib` WHERE `avtor` = ? AND `type` = 'komm'", array ($user['name']));
                    db_query("OPTIMIZE TABLE `lib`");
                }
                if ($comm_dl) {
                    db_query("DELETE FROM `download` WHERE `avtor` = ? AND `type` = 'komm'", array ($user['name']));
                    db_query("OPTIMIZE TABLE `download`");
                }
            }
            if ($guest_count && isset ($_POST['guest'])) {
                db_query("DELETE FROM `guest` WHERE `user_id` = ?", array ($user['id']));
                db_query("OPTIMIZE TABLE `guest`");
            }
            if ($forumt_count && isset ($_POST['forumt'])) {
                db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `type` = 't' AND `user_id` = ?", array ($login, $user['id']));
            }
            if (isset ($_POST['forump'])) {
                db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `type` = 'm' AND `user_id` = ?", array ($login, $user['id']));
            }
            db_query("DELETE FROM `cms_ban_users` WHERE `user_id` = ?", array ($user['id']));
            db_query("OPTIMIZE TABLE `cms_ban_users`");
            db_query("DELETE FROM `users` WHERE `id` = ? LIMIT 1", array ($user['id']));
            echo '<div class="rmenu"><p><h3>Пользователь удален!</h3></p></div>';
            break;

        default :
            echo '<form action="index.php?act=usr_del&amp;mod=del&amp;id=' . $user['id'] . '" method="post"><div class="menu"><p><h3>Чистка активности</h3>';
            if ($album)
                echo '<div><input type="checkbox" value="1" name="gallery" checked="checked" />&nbsp;Галерея, удалить альбом <span class="red">(' . $images_count . ')</span></div>';
            if ($comm_count)
                echo '<div><input type="checkbox" value="1" name="comments" checked="checked" />&nbsp;Комментарии <span class="red">(' . $comm_count . ')</span></div>';
            if ($guest_count)
                echo '<div><input type="checkbox" value="1" name="guest" checked="checked" />&nbsp;Гостевая <span class="red">(' . $guest_count . ')</span></div>';
            if ($forumt_count)
                echo '<div><input type="checkbox" value="1" name="forumt" checked="checked" />&nbsp;Форум, темы <span class="red">(' . $forumt_count . ')</span></div>';
            if ($forump_count)
                echo '<div><input type="checkbox" value="1" name="forump" checked="checked" />&nbsp;Форум, посты <span class="red">(' . $forump_count . ')</span></div>';
            if ($forumt_count || $forump_count)
                echo '<small><span class="gray">При чистке форума, темы и посты переходят в режим "скрытые"</span></small>';
            echo '</p></div><div class="rmenu"><p>Вы действительно хотите удалить данного пользователя?';
            echo '</p><p><input type="submit" value="Удалить" name="submit" />';
            echo '</p></div></form>';
            echo '<div class="phdr"><a href="../str/anketa.php?id=' . $user['id'] . '">В анкету</a></div>';
    }
}
else {
    echo display_error($error);
}
echo '<p><a href="index.php?act=usr_list">Список пользователей</a><br /><a href="index.php">Админ панель</a></p>';

?>