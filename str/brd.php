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

$headmod = 'birth';
$textl = '今日寿星';
require_once ("../incfiles/core.php");
require_once ("../incfiles/head.php");

$q = db_query("select * from `users` where `dayb`=? and `monthb`=? and `preg`='1'", array ($day, $mon));
$count = $q->rowCount();
if (empty ($_GET['page'])) {
    $page = 1;
}
else {
    $page = intval($_GET['page']);
}
$start = $page * 10 - 10;
if ($count < $start + 10) {
    $end = $count;
}
else {
    $end = $start + 10;
}
$i = 0;
while ($arr = $q->fetch()) {
    if ($i >= $start && $i < $end) {
        $pol = '';
        if ($arr['sex'] == "m") {
            $pol = "<img src='../theme/" . $set_user['skin'] . "/images/m.png' alt=''/>";
        }
        elseif ($arr['sex'] == "zh") {
            $pol = "<img src='../theme/" . $set_user['skin'] . "/images/w.png' alt=''/>";
        }

        if (empty ($_SESSION['uid']) || $_SESSION['uid'] == $arr['id']) {
            print "$pol <b>$arr[name]</b>";
        }
        else {
            print "$pol <a href='pradd.php?adr=" . $arr['id'] . "&amp;act=write&amp;bir'>$arr[name]</a>";
        }
        switch ($arr['rights']) {
            case 7 :
                echo ' [管理] ';
                break;
            case 6 :
                echo ' [超版] ';
                break;
            case 5 :
                echo ' [文库版主] ';
                break;
            case 4 :
                echo ' [下载版主] ';
                break;
            case 3 :
                echo ' [论坛版主] ';
                break;
            case 2 :
                echo ' [聊天版主] ';
                break;
            case 1 :
                echo ' [执法] ';
                break;
        }

        $ontime = $arr['lastdate'];
        $ontime2 = $ontime + 300;
        if ($realtime > $ontime2) {
            echo " [离线]<br/>";
        }
        else {
            echo " [在线]<br/>";
        }

    }
    ++$i;
}
if ($count > 10)

    {
    echo "<hr/>";
    $ba = ceil($count / 10);
    echo "页码：<br/>";
    $asd = $start - (10);
    $asd2 = $start + (10 * 2);
    if ($start != 0) {
        echo '<a href="brd.php?page=' . ($page - 1) . '">&lt;&lt;</a> ';
    }
    if ($asd < $count && $asd > 0) {
        echo ' <a href="brd.php?page=1&amp;">1</a> .. ';
    }
    $page2 = $ba - $page;
    $pa = ceil($page / 2);
    $paa = ceil($page / 3);
    $pa2 = $page + floor($page2 / 2);
    $paa2 = $page + floor($page2 / 3);
    $paa3 = $page + (floor($page2 / 3) * 2);
    if ($page > 13) {
        echo ' <a href="brd.php?page=' . $paa . '">' . $paa . '</a> <a href="brd.php?page=' . ($paa + 1) . '">' . ($paa + 1) . '</a> .. <a href="brd.php?page=' . ($paa * 2) . '">' . ($paa * 2) . '</a> <a href="brd.php?page=' . ($paa * 2 +
        1) . '">' . ($paa * 2 + 1) . '</a> .. ';
    }
    elseif ($page > 7) {
        echo ' <a href="brd.php?page=' . $pa . '">' . $pa . '</a> <a href="brd.php?page=' . ($pa + 1) . '">' . ($pa + 1) . '</a> .. ';
    }
    for ($i = $asd; $i < $asd2;) {
        if ($i < $count && $i >= 0) {
            $ii = floor(1 + $i / 10);

            if ($start == $i) {
                echo " <b>$ii</b>";
            }
            else {
                echo ' <a href="brd.php?page=' . $ii . '">' . $ii . '</a> ';
            }
        }
        $i = $i + 10;
    }
    if ($page2 > 12) {
        echo ' .. <a href="brd.php?page=' . $paa2 . '">' . $paa2 . '</a> <a href="brd.php?page=' . ($paa2 + 1) . '">' . ($paa2 + 1) . '</a> .. <a href="brd.php?page=' . ($paa3) . '">' . ($paa3) . '</a> <a href="brd.php?page=' . ($paa3 + 1)
        . '">' . ($paa3 + 1) . '</a> ';
    }
    elseif ($page2 > 6) {
        echo ' .. <a href="brd.php?page=' . $pa2 . '">' . $pa2 . '</a> <a href="brd.php?page=' . ($pa2 + 1) . '">' . ($pa2 + 1) . '</a> ';
    }
    if ($asd2 < $count) {
        echo ' .. <a href="brd.php?page=' . $ba . '">' . $ba . '</a>';
    }
    if ($count > $start + 10) {
        echo ' <a href="brd.php?page=' . ($page + 1) . '">&gt;&gt;</a>';
    }
    echo
    "<form action='brd.php'>跳转到页面：<br/><input type='text' name='page' title='请输入页码'/><br/><input type='submit' title='点击跳转' value='跳转'/></form>";
}

echo "<hr/>今日共有 $count 位寿星<br/>";

require_once ("../incfiles/end.php");

?>