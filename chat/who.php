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
        $typ = mysql_query("select * from `chat` where id='" . $id . "';");
        $ms = mysql_fetch_array($typ);
        if ($ms['type'] != "r") {
            echo "Ошибка!<br/><a href='index.php?'>В чат</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        echo "Кто в комнате <font color='" . $cntem . "'>$ms[text]</font><hr/>";
        $onltime = $realtime - 300;
        $i = 0;
        $q = mysql_query("SELECT * FROM `users` WHERE `lastdate` >= '" . intval($onltime) . "' AND `place` = 'chat,$id'");
        while ($arr = mysql_fetch_array($q)) {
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
        $q1 = mysql_query("SELECT `name` FROM `users` WHERE `lastdate` >= '" . intval($onltime) . "' AND `place` = 'chat'");
        while ($arr1 = mysql_fetch_array($q1)) {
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
        $kom = mysql_query("select * from `chat` where type='r' order by realid ;");
        while ($mass = mysql_fetch_array($kom)) {
            echo "<a href='index.php?id=" . $mass['id'] . "'><font color='" . $cntem . "'>$mass[text]</font></a><br/>";

            $q = mysql_query("SELECT `name` FROM `users` WHERE `lastdate` >= '" . intval($onltime) . "' AND `place` = 'chat,$mass[id]'");
            while ($arr = mysql_fetch_array($q)) {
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