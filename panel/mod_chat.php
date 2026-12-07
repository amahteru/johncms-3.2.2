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

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights < 7)
    die('Error: restricted access');

echo '<div class="phdr"><a href="index.php"><b>Админ панель</b></a> | Управление Чатом</div>';
switch ($mod) {
    case 'del' :
        if (empty ($_GET['id'])) {
            echo "Ошибка!<br/><a href='chat.php?'>В управление чатом</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        $typ = db_query("select * from `chat` where id=?", array ($id));
        $ms = $typ->fetch();
        if (($ms['type'] ?? null) != "r") {
            echo "Ошибка!<br/><a href='chat.php?'>В управление чатом</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        switch ($ms['type']) {
            case 'r' :
                if (isset ($_GET['yes'])) {
                    $mes = db_query("select * from `chat` where refid=?", array ($id));
                    while ($mes1 = $mes->fetch()) {
                        db_query("delete from `chat` where `id`=?", array ($mes1['id']));
                    }
                    db_query("delete from `chat` where `id`=?", array ($id));
                    header("Location: index.php?act=mod_chat");
                }
                else {
                    echo "Вы уверены,что хотите удалить комнату $ms[text]?<br/><a href='index.php?act=mod_chat&amp;mod=del&amp;id=" . $id . "&amp;yes'>Да</a> | <a href='index.php?act=mod_chat'>Нет</a><br/>";
                }
                break;
            default :
                echo "Ошибка!<br/><a href='index.php?act=mod_chat'>В управление чатом</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
                break;
        }
        break;

    case 'add' :
        if (isset ($_POST['submit'])) {
            if ((empty ($_POST['tr'])) && (empty ($_POST['nr']))) {
                echo "Вы не ввели имя комнаты!<br/><a href='chat.php?act=crroom'>Повторить</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            $nr = check($_POST['nr']);
            $tr = check($_POST['tr']);
            if ($tr == "vik") {
                $nr = "Викторина";
            }
            if ($tr == "in") {
                $nr = "Интим";
            }
            $q = db_query("select * from `chat` where type='r' order by realid desc");
            $q1 = $q->rowCount();
            if ($q1 == 0) {
                $rid = 1;
            }
            else {
                while ($arr = $q->fetch()) {
                    $arr1[] = $arr['realid'];
                }
                $rid = $arr1[0] + 1;
            }
            db_query("INSERT INTO `chat` SET
            `realid` = ?,
            `type` = 'r',
            `dpar` = ?,
            `text` = ?", array ($rid, $tr, $nr));
            header("Location: index.php?act=mod_chat");
        }
        else {
            echo "Добавление комнаты:<br/><form action='index.php?act=mod_chat&amp;mod=add' method='post'>Тип комнаты<br/><select name='tr'><option value=''>простая</option>";
            $v = db_query("select * from `chat` where type='r' and dpar='vik'");
            $v1 = $v->rowCount();
            $a = db_query("select * from `chat` where type='r' and dpar='in'");
            $a1 = $a->rowCount();
            if ($v1 == 0) {
                echo "<option value='vik'>викторина</option>";
            }
            if ($a1 == 0) {
                echo "<option value='in'>интим</option>";
            }
            echo "</select><br/>Название(если простая):<br/><input type='text' name='nr'/><br/><input type='submit' name='submit' value='Ok!'/><br/></form>";
            echo "<a href='index.php?act=mod_chat'>В управление чатом</a><br/>";
        }
        break;

    case 'edit' :
        if (!$id) {
            echo "Ошибка!<br/><a href='index.php?act=mod_chat'>В управление чатом</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        $typ = db_query("select * from `chat` where id=?", array ($id));
        $ms = $typ->fetch();
        if (($ms['type'] ?? null) != "r") {
            echo "Ошибка!<br/><a href='chat.php?'>В управление чатом</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        if (isset ($_POST['submit'])) {
            if ((empty ($_POST['tr'])) && ((empty ($_POST['nr'])) || $_POST['nr'] == "Викторина" || $_POST['nr'] == "Интим")) {
                echo "Вы не ввели новое название!<br/><a href='chat.php?act=edit&amp;id=" . $id . "'>Повторить</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            $nr = check(trim($_POST['nr']));
            $tr = check(trim($_POST['tr']));
            if ($tr == "vik") {
                $nr = "Викторина";
            }
            if ($tr == "in") {
                $nr = "Интим";
            }
            db_query("update `chat` set  dpar=?,text=? where id=?", array ($tr, $nr, $id));
            header("Location: index.php?act=mod_chat");
        }
        else {
            echo "Изменить комнату<br/><form action='index.php?act=mod_chat&amp;mod=edit&amp;id=" . $id . "' method='post'>Тип комнаты<br/><select name='tr'>";
            $v = db_query("select * from `chat` where type='r' and dpar='vik'");
            $v1 = $v->rowCount();
            $a = db_query("select * from `chat` where type='r' and dpar='in'");
            $a1 = $a->rowCount();
            if (empty ($ms['dpar'])) {
                echo "<option value=''>простая</option>";
                if ($v1 == 0) {
                    echo "<option value='vik'>викторина</option>";
                }
                if ($a1 == 0) {
                    echo "<option value='in'>интим</option>";
                }
            }

            if ($ms['dpar'] == "vik") {
                echo "<option value='vik'>викторина</option><option value=''>простая</option>";
                if ($a1 == 0) {
                    echo "<option value='in'>интим</option>";
                }
            }

            if ($ms['dpar'] == "in") {
                echo "<option value='in'>интим</option><option value=''>простая</option>";
                if ($v1 == 0) {
                    echo "<option value='vik'>викторина</option>";
                }
            }
            echo "</select><br/>Изменить название(если простая):<br/><input type='text' name='nr' value='" . $ms['text'] . "'/><br/><input type='submit' name='submit' value='Ok!'/><br/></form>";
        }
        echo "<a href='index.php?act=mod_chat'>В управление чатом</a><br/>";
        break;

    case 'up' :
        ////////////////////////////////////////////////////////////
        // Перемещение комнаты на одну позицию вверх              //
        ////////////////////////////////////////////////////////////
        if ($id) {
            $req = db_query("SELECT `realid` FROM `chat` WHERE `type` = 'r' AND `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $sort = $res['realid'];
                $req = db_query("SELECT * FROM `chat` WHERE `type` = 'r' AND `realid` < ? ORDER BY `realid` DESC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['realid'];
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_chat');
        break;

    case 'down' :
        ////////////////////////////////////////////////////////////
        // Перемещение комнаты на одну позицию вниз               //
        ////////////////////////////////////////////////////////////
        if ($id) {
            $req = db_query("SELECT `realid` FROM `chat` WHERE `type` = 'r' AND `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $sort = $res['realid'];
                $req = db_query("SELECT * FROM `chat` WHERE `type` = 'r' AND `realid` > ? ORDER BY `realid` ASC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['realid'];
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_chat');
        break;

    default :
        ////////////////////////////////////////////////////////////
        // Список комнат Чата                                     //
        ////////////////////////////////////////////////////////////
        $req = db_query("SELECT * FROM `chat` WHERE `type` = 'r' ORDER BY `realid`");
        $i = 0;
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo '<b>' . $res['text'] . '</b><br />';
            echo '<div class="sub"><a href="index.php?act=mod_chat&amp;mod=up&amp;id=' . $res['id'] . '">Вверх</a> | ';
            echo '<a href="index.php?act=mod_chat&amp;mod=down&amp;id=' . $res['id'] . '">Вниз</a> | ';
            echo '<a href="index.php?act=mod_chat&amp;mod=edit&amp;id=' . $res['id'] . '">Изм.</a> | ';
            echo '<a href="index.php?act=mod_chat&amp;mod=del&amp;id=' . $res['id'] . '">Удалить</a></div></div>';
            ++$i;
        }
        echo '<div class="gmenu"><form action="index.php?act=mod_chat&amp;mod=add" method="post"><input type="submit" value="Добавить комнату" /></form></div>';
        echo '<div class="phdr"><a href="../chat/index.php">В чат</a></div>';
}

echo '<p>' . ($mod ? '<a href="index.php?act=mod_chat">Управление Чатом</a><br />' : '') . '<a href="index.php">Админ панель</a></p>';

?>