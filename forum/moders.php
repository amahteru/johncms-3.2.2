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

$headmod = 'forummod';
require_once ("../incfiles/head.php");
if (empty ($_GET['id'])) {
    echo "<font color=''>Модераторы по подфорумам</font><hr/>";
    $f = db_query("select * from `forum` where type='f'  order by realid");
    while ($f1 = $f->fetch()) {
        $mod = db_query("select * from `forum` where type='a' and refid=?", array ($f1['id']));
        $mod2 = $mod->rowCount();
        if ($mod2 != 0) {
            echo "$f1[text]<br/><br/>";
            while ($mod1 = $mod->fetch()) {
                $uz = db_query("select * from `users` where name=?", array ($mod1['from']));
                $uz1 = $uz->fetch();
                if ($uz1['rights'] == 3) {
                    if ((!empty ($_SESSION['uid'])) && ($login != $mod1['from'])) {
                        echo "<a href='../str/anketa.php?id=" . $uz1['id'] . "'><font color='" . $conik . "'>$mod1[from]</font></a>";
                    }
                    else {
                        echo $mod1['from'];
                    }
                    $ontime = $uz1['lastdate'];
                    $ontime2 = $ontime + 300;
                    if ($realtime > $ontime2) {
                        echo "<font color='" . $coffs . "'> [Off]</font><br/>";
                    }
                    else {
                        echo "<font color='" . $cons . "'> [ON]</font><br/>";
                    }
                }
            }
            echo "<hr/>";
        }
    }
}
else {
    $typ = db_query("select * from `forum` where id=?", array ($id));
    $ms = $typ->fetch();
    switch ($ms['type']) {
        case "t" :
            $q3 = db_query("select * from `forum` where type='r' and id=?", array ($ms['refid']));
            $razd = $q3->fetch();
            $q4 = db_query("select * from `forum` where type='f' and id=?", array ($razd['refid']));
            $fr = $q4->fetch();
            $mid = $razd['refid'];
            $pfr = $fr['text'];
            break;
        case "r" :
            $mid = $ms['refid'];
            $q3 = db_query("select * from `forum` where type='f' and id=?", array ($ms['refid']));
            $fr = $q3->fetch();
            $pfr = $fr['text'];
            break;
        case "f" :
            $mid = $id;
            $pfr = $ms['text'];
            break;
        default :
            echo "Ошибка!<br/><a href='index.php?'>В форум</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
            break;
    }
    $mod = db_query("select * from `forum` where type='a' and refid=?", array ($mid));
    $mod2 = $mod->rowCount();
    echo "Модеры подфорума <font color='" . $cntem . "'>$pfr</font><br/><br/>";
    if ($mod2 != 0) {
        while ($mod1 = $mod->fetch()) {
            $uz = db_query("select * from `users` where name=?", array ($mod1['from']));
            $uz1 = $uz->fetch();
            if ($uz1['rights'] == 3) {
                if ((!empty ($_SESSION['uid'])) && ($login != $mod1['from'])) {
                    echo "<a href='../str/anketa.php?id=" . $uz1['id'] . "'>$mod1[from]</a>";
                }
                else {
                    echo $mod1['from'];
                }
                $ontime = $uz1['lastdate'];
                $ontime2 = $ontime + 300;
                if ($realtime > $ontime2) {
                    echo '<span class="red"> [Off]</span><br/>';
                }
                else {
                    echo '<span class="green"> [ON]</span><br/>';
                }
            }
        }
        echo '<hr/>';
    }
    else {
        echo 'Не назначены<br/>';
    }
}
echo "<a href='index.php?id=" . $id . "'>Назад</a><br/>";

?>