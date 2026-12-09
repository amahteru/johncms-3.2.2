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

$textl = '谁在聊天室';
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
            echo "错误！<br/><a href='index.php?'>返回聊天室</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        echo "房间内在线用户：<font color=''>$ms[text]</font><hr/>";
        $onltime = $realtime - 300;
        $i = 0;
        $q = db_query("SELECT * FROM `users` WHERE `lastdate` >= ? AND `place` = ?", array (intval($onltime), 'chat,' . $id));
        while ($arr = $q->fetch()) {
            if ($ms['dpar'] != "in") {
                echo "<b>$arr[name]</b>";
                switch ($arr['rights']) {
                    case 7 :
                        echo ' [管理] ';
                        break;
                    case 6 :
                        echo ' [超版] ';
                        break;
                    case 2 :
                        echo ' [聊天版主] ';
                        break;
                    case 1 :
                        echo ' [执法] ';
                        break;
                }
                echo "<br/>";
            }
            $i++;
        }
        echo "<hr/>房间内共 $i 人<br/>";
        echo "<a href='index.php?id=" . $id . "'>返回</a><br/>";
    }
    else {
        echo "大厅内：<br/>";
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
            echo "暂无在线用户...<br/>";
        }
        $uz = array();
        $kom = db_query("select * from `chat` where type='r' order by realid ");
        while ($mass = $kom->fetch()) {
            echo "<a href='index.php?id=" . $mass['id'] . "'><font color=''>$mass[text]</font></a><br/>";

            $q = db_query("SELECT `name` FROM `users` WHERE `lastdate` >= ? AND `place` = ?", array (intval($onltime), 'chat,' . $mass['id']));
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
                    echo "共计：$c<br/>";
                }
            }
            else {
                echo "暂无在线用户...<br/>";
            }
            $uz = array();
        }
    }
    echo "<hr/><a href='index.php'>返回聊天室</a><br/>";
}
else {
    echo "您尚未登录！<br/>";
}
require_once ("../incfiles/end.php");

?>