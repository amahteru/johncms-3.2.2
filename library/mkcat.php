<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                                                                    //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@johncms.com                     //
// Олег Касьянов aka AlkatraZ          alkatraz@johncms.com                   //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 5 || $rights >= 6) {
    if ($_GET['id'] == "") {
        echo "Ошибка<br/><a href='index.php?'>В библиотеку</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval($_GET['id']);
    $typ = db_query("select * from `lib` where id=?", array ($id));
    $ms = $typ->fetch();
    if ($id != 0 && ($ms['type'] == "bk" || $ms['type'] == "komm")) {
        echo "Ошибка<br/><a href='index.php?'>В библиотеку</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if (isset ($_POST['submit'])) {
        if (empty ($_POST['text'])) {
            echo "Вы не ввели название!<br/><a href='index.php?act=mkcat&amp;id=" . $id . "'>Повторить</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        $text = check($_POST['text']);
        $user = intval($_POST['user'] ?? null);
        $typs = intval($_POST['typs']);
        db_query("INSERT INTO `lib` (
				refid,
				time,
				type,
				text,
				ip,
				soft
				) VALUES(
				?,
				?,
				'cat',
				?,
				?,
				?)", array ($id, $realtime, $text, $typs, $user));
        $cid = $db->lastInsertId();
        echo "Категория создана<br/><a href='index.php?id=" . $cid . "'>В категорию</a><br/>";
    }
    else {
        echo "Добавление категории<br/><form action='index.php?act=mkcat&amp;id=" . $id .
        "' method='post'>Введите название:<br/><input type='text' name='text'/><br/>Тип категории(для статей или вложенных категорий)<br/><select name='typs'><option value='1'>Категории</option><option value='0'>Статьи</option></select><hr/><input type='checkbox' name='user' value='1'/>Если тип-Статьи,разрешить юзерам добавлять свои статьи?<hr/><input type='submit' name='submit' value='Ok!'/><br/></form><a href ='index.php?id="
        . $id . "'>Назад</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>