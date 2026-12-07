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

define('_IN_JOHNCMS', 1);

$textl = 'Кто в чате';
$headmod = "chat";
require_once ("../incfiles/core.php");
if ($user_id && strpos($datauser['place'], 'chat,') === 0)
    $headmod = $datauser['place'];
require_once ("../incfiles/head.php");

if (!empty ($_SESSION['uid'])) {
    if (!empty ($_GET['id'])) {
        $id = intval(check($_GET['id']));
        $typ = db_query("select * from `chat` where id=?", array ($id));
        $ms = $typ->fetch();
        if (($ms['type'] ?? null) != "r") {
            echo "Ошибка!<br/><a href='index.php?'>В чат</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        echo "Кто в комнате <font color=''>$ms[text]</font><hr/>";
        $onltime = $realtime - 300;
        $i = 0;
        $q = db_query("SELECT * FROM `users` WHERE `lastdate` >= ? AND `place` = ?", array (intval($onltime), 'c' . 'h' . 'a' . 't' . ',' . $id));
        while ($arr = $q->fetch()) {
            if ($ms['dpar'] != "in") {
                echo "<b>$arr[name]</b>";
                switch ($arr['rights']) {
                    case 7 :
                        echo ' Adm ';
                        break;
                    case 6 :
                        echo ' Smd ';
                        break;
                    case 2 :
                        echo ' Mod ';
                        break;
                    case 1 :
                        echo ' Kil ';
                        break;
                }
                echo "<br/>";
            }
            $i++;
        }
        echo "<hr/>В комнате $i человек<br/>";
        echo "<a href='index.php?id=" . $id . "'>Назад</a><br/>";
    }
    else {
        echo "В прихожей:<br/>";
        $onltime = $realtime - 300;
        $uz = array();
        $q1 = db_query("SELECT `name` FROM `users` WHERE `lastdate` >= ? AND `place` = 'chat'", array (intval($onltime)));
        while ($arr1 = $q1->fetch()) {
            $uz[] = $arr1['name'];
        }
        $c = count($uz);
        if ($c != 0) {
            $uz1 = implode(",", $uz);
            echo "$uz1<br/>";
        }
        else {
            echo "Никого...<br/>";
        }
        $uz = array();
        $kom = db_query("select * from `chat` where type='r' order by realid ");
        while ($mass = $kom->fetch()) {
            echo "<a href='index.php?id=" . $mass['id'] . "'><font color=''>$mass[text]</font></a><br/>";

            $q = db_query("SELECT `name` FROM `users` WHERE `lastdate` >= ? AND `place` = ?", array (intval($onltime), 'c' . 'h' . 'a' . 't' . ',' . $mass['id']));
            while ($arr = $q->fetch()) {
                $uz[] = $arr['name'];
            }
            $c = count($uz);
            if ($c != 0) {
                $uz1 = implode(",", $uz);
                if ($mass['dpar'] != "in") {
                    echo "$uz1<br/>";
                }
                else {
                    echo "Всего: $c<br/>";
                }
            }
            else {
                echo "Никого...<br/>";
            }
            $uz = array();
        }
    }
    echo "<hr/><a href='index.php'>В чат</a><br/>";
}
else {
    echo "Вы не авторизованы!<br/>";
}
require_once ("../incfiles/end.php");

?>