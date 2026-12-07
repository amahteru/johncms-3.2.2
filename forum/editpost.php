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

require_once ('../incfiles/head.php');

if (!$user_id || !$id) {
    echo display_error('Неправильные данные');
    require_once ('../incfiles/end.php');
    exit;
}
$req = db_query("SELECT * FROM `forum` WHERE `id` = ? AND `type` = 'm' " . ($rights >= 7 ? "" : " AND `close` != '1'") . " LIMIT 1", array ($id));
if ($req->rowCount()) {
    ////////////////////////////////////////////////////////////
    // Предварительные проверки                               //
    ////////////////////////////////////////////////////////////
    $res = $req->fetch();
    $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">=" : "<=") . " ?" . ($rights < 7 ? " AND `close` != '1'" : ''), array ($res['refid'], $id))->fetchColumn() / $kmess);
    $posts = db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `close` != '1'", array ($res['refid']))->fetchColumn();
    $link = 'index.php?id=' . $res['refid'] . '&amp;page=' . $page;
    $error = false;
    if ($rights == 3 || $rights >= 6) {
        // Проверка для Администрации
        if ($res['user_id'] != $user_id) {
            $req_u = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($res['user_id']));
            if ($req_u->rowCount()) {
                $res_u = $req_u->fetch();
                if ($res_u['rights'] > $datauser['rights'])
                    $error = 'Вы не можете менять пост старшего Вас по должности<br /><a href="' . $link . '">Назад</a>';
            }
        }
    }
    else {
        // Проверка для обычных юзеров
        if ($res['user_id'] != $user_id)
            $error = 'Вы пытаетесь изменить чужой пост<br /><a href="' . $link . '">Назад</a>';
        if (!$error) {
            $req_m = db_query("SELECT * FROM `forum` WHERE `refid` = ? ORDER BY `id` DESC LIMIT 1", array ($res['refid']));
            $res_m = $req_m->fetch();
            if ($res_m['user_id'] != $user_id)
                $error = 'Ваш пост уже не последний и Вы не можете его менять<br /><a href="' . $link . '">Назад</a>';
            elseif ($res['time'] < $realtime - 300)
                $error = 'С момента создания поста прошло более 5 минут и Вы не можете его редактировать<br /><a href="' . $link . '">Назад</a>';
        }
    }
}
else {
    $error = 'Пост не существует, или был удален<br /><a href="index.php">Форум</a>';
}

if (!$error) {
    switch ($do) {
            case 'restore' :
                ////////////////////////////////////////////////////////////
                // Восстановление удаленного поста                        //
                ////////////////////////////////////////////////////////////
                $req_u = db_query("SELECT `postforum` FROM `users` WHERE `id` = ? LIMIT 1", array ($res['user_id']));
                if ($req_u->rowCount()) {
                    // Добавляем один балл к счетчику постов юзера
                    $res_u = $req_u->fetch();
                    db_query("UPDATE `users` SET `postforum` = ? WHERE `id` = ? LIMIT 1", array ($res_u['postforum'] + 1, $res['user_id']));
                }
                db_query("UPDATE `forum` SET `close` = '0', `close_who` = ? WHERE `id` = ? LIMIT 1", array ($login, $id));
                header('Location: ' . $link);
                break;

            case 'delete' :
            if ($res['close'] != 1) {
                $req_u = db_query("SELECT `postforum` FROM `users` WHERE `id` = ? LIMIT 1", array ($res['user_id']));
                if ($req_u->rowCount()) {
                    // Вычитаем один балл из счетчика постов юзера
                    $res_u = $req_u->fetch();
                    $postforum = $res_u['postforum'] > 0 ? $res_u['postforum'] - 1 : 0;
                    db_query("UPDATE `users` SET `postforum` = ? WHERE `id` = ? LIMIT 1", array ($postforum, $res['user_id']));
                }
            }
            if ($rights == 9 && !isset ($_GET['hide'])) {
                ////////////////////////////////////////////////////////////
                // Удаление поста (для Супервизоров)                      //
                ////////////////////////////////////////////////////////////
                // Если есть прикрепленный файл, удаляем его
                $req_f = db_query("SELECT * FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($id));
                if ($req_f->rowCount()) {
                    $res_f = $req_f->fetch();
                    unlink('files/' . $res_f['filename']);
                    db_query("DELETE FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($id));
                }
                // Формируем ссылку на нужную страницу темы
                $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">" : "<") . " ?", array ($res['refid'], $id))->fetchColumn() / $kmess);
                db_query("DELETE FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
                if ($posts < 2) {
                    // Пересылка на удаление всей темы
                    header('Location: index.php?act=deltema&id=' . $res['refid']);
                }
                else {
                    header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
                }
            }
            else {
                ////////////////////////////////////////////////////////////
                // Скрытие поста                                          //
                ////////////////////////////////////////////////////////////
                $req_f = db_query("SELECT * FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($id));
                if ($req_f->rowCount()) {
                    // Если есть прикрепленный файл, скрываем его
                    db_query("UPDATE `cms_forum_files` SET `del` = '1' WHERE `post` = ? LIMIT 1", array ($id));
                }
                if ($posts == 1) {
                    // Если это был последний пост темы, то скрываем саму тему
                    $res_l = db_query("SELECT `refid` FROM `forum` WHERE `id` = ? LIMIT 1", array ($res['refid']))->fetch();
                    db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? AND `type` = 't' LIMIT 1", array ($login, $res['refid']));
                    header('Location: index.php?id=' . $res_l['refid']);
                }
                else {
                    db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? LIMIT 1", array ($login, $id));
                    header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
                }
            }
            break;

        case 'del' :            ////////////////////////////////////////////////////////////
            // Удаление поста, предварительное напоминание            //
            ////////////////////////////////////////////////////////////
            echo '<div class="phdr"><b>Форум:</b> удалить сообщение</div>';
            echo '<div class="rmenu"><p>';
            if ($posts == 1)
                echo 'ВНИМАНИЕ!<br />Это последний пост темы. В случае его удаления, будет ' . ($rights >= 7 ? 'скрыта' : 'удалена') . ' сама тема<br />';
            echo 'Вы действительно хотите удалить?';
            echo '</p><p><a href="' . $link . '">Не удалять</a> | <a href="index.php?act=editpost&amp;do=delete&amp;id=' . $id . '">Удалить</a>';
            if ($rights == 9)
                echo ' | <a href="index.php?act=editpost&amp;do=delete&amp;hide&amp;id=' . $id . '">Скрыть</a>';
            echo '</p></div>';
            echo '<div class="phdr"><small>В случае удаления, из счетчика постов форума будет вычтен один балл</small></div>';
            break;

        default :            ////////////////////////////////////////////////////////////
            // Редактирование поста                                   //
            ////////////////////////////////////////////////////////////
            if (isset ($_POST['submit'])) {
                if (empty ($_POST['msg'])) {
                    echo display_error('Вы не ввели сообщение!<br/><a href="index.php?act=editpost&amp;id=' . $id . '">Повторить</a>');
                    require_once ('../incfiles/end.php');
                    exit;
                }
                $msg = trim($_POST['msg']);
                if (($_POST['msgtrans'] ?? null) == 1) {
                    $msg = trans($msg);
                }
                db_query("UPDATE `forum` SET
                `tedit` = ?,
                `edit` = ?,
                `kedit` = ?,
                `text` = ?
                WHERE `id` = ?", array ($realtime, $login, $res['kedit'] + 1, $msg, $id));
                header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
            }
            else {
                echo '<div class="phdr"><b>Форум:</b> изменить сообщение</div>';
                echo '<div class="rmenu"><form action="?act=editpost&amp;id=' . $id . '&amp;start=' . $start . '" method="post">';
                echo '<textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg">' . htmlentities($res['text'], ENT_QUOTES, 'UTF-8') . '</textarea><br/>';
                if ($set_user['translit'])
                    echo '<input type="checkbox" name="msgtrans" value="1" /> Транслит сообщения<br/>';
                echo "<input type='submit' title='Нажмите для отправки' name='submit' value='Отправить'/></form></div>";
                echo '<div class="phdr"><a href="index.php?act=trans">Транслит</a> | <a href="../str/smile.php">Смайлы</a></div>';
                echo '<p><a href="' . $link . '">Назад</a></p>';
            }
    }
}
else {
    // Выводим сообщения об ошибках
    echo display_error($error);
}

require_once ('../incfiles/end.php');

?>