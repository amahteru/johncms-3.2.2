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
if (!$id || !$user_id || !empty($ban['1']) || !empty($ban['11'])) {
    header("Location: index.php");
    exit;
}

// Проверка на флуд
$flood = antiflood();
if ($flood) {
    require_once('../incfiles/head.php');
    echo display_error('Вы не можете так часто добавлять сообщения<br />Пожалуйста, подождите ' . $flood . ' сек.', '<a href="?id=' . $id . '&amp;start=' . $start . '">Назад</a>');
    require_once('../incfiles/end.php');
    exit;
}

$type = db_query("SELECT * FROM `forum` WHERE `id` = ?", array ($id));
$type1 = $type->fetch();
$tip = $type1['type'];
if ($tip != "r") {
    require_once("../incfiles/head.php");
    echo "Ошибка!<br/><a href='?'>В форум</a><br/>";
    require_once("../incfiles/end.php");
    exit;
}
if (isset($_POST['submit'])) {
    $error = false;
    $th = isset($_POST['th']) ? trim($_POST['th']) : '';
    $msg = isset($_POST['msg']) ? trim($_POST['msg']) : '';
    if (empty($th))
        $error = '<div>Вы не ввели название темы</div>';
    if (mb_strlen($th) < 2)
        $error = 'Название темы слишком короткое';
    if (empty($msg))
        $error .= '<div>Вы не ввели сообщение</div>';
    if (!$error) {
        $th = check(mb_substr($th, 0, 100));
        if (($_POST['msgtrans'] ?? null) == 1) {
            $th = trans($th);
            $msg = trans($msg);
        }
        $msg = preg_replace_callback('~\\[url=(http://.+?)\\](.+?)\\[/url\\]|(http://(www.)?[0-9a-zA-Z\.-]+\.[0-9a-zA-Z]{2,6}[0-9a-zA-Z/\?\.\~&amp;_=/%-:#]*)~', 'forum_link', $msg);
        // Прверяем, есть ли уже такая тема в текущем разделе?
        if (db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 't' AND `refid` = ? AND `text` = ?", array ($id, $th))->fetchColumn() > 0)
            $error = 'Тема с таким названием уже есть в этом разделе';
        // Проверяем, не повторяется ли сообщение?
        $req = db_query("SELECT * FROM `forum` WHERE `user_id` = ? AND `type` = 'm' ORDER BY `time` DESC", array ($user_id));
        if ($req->rowCount() > 0) {
            $res = $req->fetch();
            if ($msg == $res['text'])
                $error = 'Такое сообщение уже было';
        }
    }
    if (!$error) {
        // Добавляем тему
        db_query("INSERT INTO `forum` SET
        `refid` = ?,
        `type` = 't',
        `time` = ?,
        `user_id` = ?,
        `from` = ?,
        `text` = ?", array ($id, $realtime, $user_id, $login, $th));
        $rid = $db->lastInsertId();
        // Добавляем текст поста
        db_query("INSERT INTO `forum` SET
        `refid` = ?,
        `type` = 'm',
        `time` = ?,
        `user_id` = ?,
        `from` = ?,
        `ip` = ?,
        `soft` = ?,
        `text` = ?", array ($rid, $realtime, $user_id, $login, $ipp, $agn, $msg));
        $postid = $db->lastInsertId();
        // Записываем счетчик постов юзера
        $fpst = $datauser['postforum'] + 1;
        db_query("UPDATE `users` SET  `postforum` = ?, `lastpost` = ? WHERE `id` = ?", array ($fpst, $realtime, $user_id));
        // Ставим метку о прочтении
        db_query("INSERT INTO `cms_forum_rdm` SET  `topic_id`=?, `user_id`=?, `time`=?", array ($rid, $user_id, $realtime));
        if (($_POST['addfiles'] ?? null) == 1)
            header("Location: index.php?id=$postid&act=addfile");
        else
            header("Location: index.php?id=$rid");
    } else {
        // Выводим сообщение об ошибке
        require_once('../incfiles/head.php');
        echo '<div class="rmenu"><p>ОШИБКА!<br />' . $error . '<br /><a href="index.php?act=nt&amp;id=' . $id . '">Повторить</a></p></div>';
        require_once('../incfiles/end.php');
        exit;
    }
} else {
    require_once('../incfiles/head.php');
    if ($datauser['postforum'] == 0) {
        if (!isset($_GET['yes'])) {
            include('../pages/forum.txt');
            echo "<a href='index.php?act=nt&amp;id=" . $id . "&amp;yes'>Согласен</a> | <a href='index.php?id=" . $id . "'>Не согласен</a><br/>";
            require_once('../incfiles/end.php');
            exit;
        }
    }
    echo '<div class="phdr">Добавление темы</div><div class="menu">Раздел: ' . $type1['text'] . '</div>';
    echo '<form action="index.php?act=nt&amp;id=' . $id . '" method="post">';
    echo '<div class="gmenu"><p>Название(max. 100):<br/><input type="text" size="20" maxlength="100" name="th"/><br/>';
    echo 'Сообщение:<br/><textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg"></textarea><br />';
    echo '<input type="checkbox" name="addfiles" value="1" /> Добавить файл';
    if ($set_user['translit'])
        echo '<br /><input type="checkbox" name="msgtrans" value="1" /> Транслит сообщения';
    echo '</p><p><input type="submit" name="submit" value="Отправить"/></p></div></form>';
    echo '<div class="phdr"><a href="index.php?act=trans">Транслит</a> | <a href="../str/smile.php">Смайлы</a></div>';
    echo '<p><a href="?id=' . $id . '">Назад</a></p>';
}

?>