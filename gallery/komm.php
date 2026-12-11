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

defined('_IN_JOHNCMS') or die('禁止直接访问');

if (!$id) {
    echo '<p>未选择照片<br/><a href="index.php">返回</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
if (!$set['mod_gal_comm'] && $rights < 7) {
    echo '<p>评论已关闭<br/><a href="index.php">返回相册</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
$req = db_query("SELECT * FROM `gallery` WHERE `type` = 'ft' AND `id` = ? LIMIT 1", array ($id));
if ($req->rowCount() != 1) {
    echo '<p>未选择照片<br/><a href="index.php">返回</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
$mess = db_query("SELECT * FROM `gallery` WHERE `type` = 'km' AND `refid` = ? ORDER BY `time` DESC", array ($id));
$countm = $mess->rowCount();
if ($user_id && empty($ban['1']) && empty($ban['10']) && empty($ban['14'])) {
    echo "<a href='?act=addkomm&amp;id=" . $id . "'>发表评论</a><br/>";
}
if (empty ($_GET['page'])) {
    $page = 1;
}
else {
    $page = intval($_GET['page']);
}
$start = $page * $kmess - $kmess;
if ($countm < $start + $kmess) {
    $end = $countm;
}
else {
    $end = $start + $kmess;
}
$i = 0;
while ($mass = $mess->fetch()) {
    if ($i >= $start && $i < $end) {
        $d = $i / 2;
        $d1 = ceil($d);
        $d2 = $d1 - $d;
        $d3 = ceil($d2);
        if ($d3 == 0) {
            $div = "<div class='c'>";
        }
        else {
            $div = "<div class='b'>";
        }
        $uz = db_query("select * from `users` where name=?", array ($mass['avtor']));
        $mass1 = $uz->fetch();
        echo "$div";
        if ($mass1 && $user_id && $user_id != $mass1['id']) {
            echo "<a href='../str/anketa.php?id=" . $mass1['id'] . "'>$mass[avtor]</a>";
        }
        else {
            echo "$mass[avtor]";
        }
        $vr = $mass['time'] + $set_user['sdvig'] * 3600;
        $vr1 = date("Y-m-d H:i", $vr);
        switch ($mass1['rights'] ?? 0) {
            case 7 :
                echo ' [管理] ';
                break;
            case 6 :
                echo ' [超版] ';
                break;
            case 1 :
                echo ' [执法] ';
                break;
        }
        $ontime = $mass1['lastdate'] ?? 0;
        $ontime2 = $ontime + 300;
        if ($realtime > $ontime2) {
            echo " [离线]";
        }
        else {
            echo " [在线]";
        }
        echo "($vr1)<br/>";
        $text = tags($mass['text']);
        if ($set_user['smileys'])
            $text = smileys($text, ($mass1['rights'] ?? null) >= 1 ? 1 : 0);
        echo $text . '<br/>';
        if ($rights >= 6) {
            echo '<div class="func"><a href="index.php?act=delmes&amp;id=' . $mass['id'] . '&amp;token=' . csrf_token() . '">删除</a><br />' . $mass['ip'] . ' - ' . $mass['soft'] . '</div>';
        }
        echo "</div>";
    }
    ++$i;
}
if ($countm > $kmess)

    {
    echo "<hr/>";
    $ba = ceil($countm / $kmess);
    echo "页码：<br/>";
    $asd = $start - ($kmess);
    $asd2 = $start + ($kmess * 2);
    if ($start != 0) {
        echo '<a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($page - 1) . '">&lt;&lt;</a> ';
    }
    if ($asd < $countm && $asd > 0) {
        echo ' <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=1&amp;">1</a> .. ';
    }
    $page2 = $ba - $page;
    $pa = ceil($page / 2);
    $paa = ceil($page / 3);
    $pa2 = $page + floor($page2 / 2);
    $paa2 = $page + floor($page2 / 3);
    $paa3 = $page + (floor($page2 / 3) * 2);
    if ($page > 13) {
        echo ' <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . $paa . '">' . $paa . '</a> <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($paa + 1) . '">' . ($paa + 1) . '</a> .. <a href="index.php?act=komm&amp;id=' . $id . '&amp;page='
        . ($paa * 2) . '">' . ($paa * 2) . '</a> <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($paa * 2 + 1) . '">' . ($paa * 2 + 1) . '</a> .. ';
    }
    elseif ($page > 7) {
        echo ' <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . $pa . '">' . $pa . '</a> <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($pa + 1) . '">' . ($pa + 1) . '</a> .. ';
    }
    for ($i = $asd; $i < $asd2;) {
        if ($i < $countm && $i >= 0) {
            $ii = floor(1 + $i / $kmess);

            if ($start == $i) {
                echo " <b>$ii</b>";
            }
            else {
                echo ' <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . $ii . '">' . $ii . '</a> ';
            }
        }
        $i = $i + $kmess;
    }
    if ($page2 > 12) {
        echo ' .. <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . $paa2 . '">' . $paa2 . '</a> <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($paa2 + 1) . '">' . ($paa2 + 1) .
        '</a> .. <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($paa3) . '">' . ($paa3) . '</a> <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($paa3 + 1) . '">' . ($paa3 + 1) . '</a> ';
    }
    elseif ($page2 > 6) {
        echo ' .. <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . $pa2 . '">' . $pa2 . '</a> <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($pa2 + 1) . '">' . ($pa2 + 1) . '</a> ';
    }
    if ($asd2 < $countm) {
        echo ' .. <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . $ba . '">' . $ba . '</a>';
    }
    if ($countm > $start + $kmess) {
        echo ' <a href="index.php?act=komm&amp;id=' . $id . '&amp;page=' . ($page + 1) . '">&gt;&gt;</a>';
    }
    echo "<form action='index.php'>跳转到页码：<br/><input type='hidden' name='id' value='" . $id .
    "'/><input type='hidden' name='act' value='komm'/><input type='text' name='page' title='请输入页码'/><br/><input type='submit' title='点击跳转' value='跳转'/></form>";
}
echo "<br/>评论总数：$countm";
echo '<br/><a href="?id=' . $id . '">返回照片</a><br/>';
echo "<a href='index.php'>返回相册</a><br/>";

?>