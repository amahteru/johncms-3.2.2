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
    echo '<div class="phdr">文章审核</div>';
    if ($id && isset ($_GET['yes']) && csrf_check()) {
        db_query("UPDATE `lib` SET `moder` = '1' , `time` = ? WHERE `id` = ?", array ($realtime, $id));
        $req = db_query("SELECT `name` FROM `lib` WHERE `id` = ?", array ($id));
        $res = $req->fetch();
        echo '<div class="rmenu">文章 <b>' . htmlentities($res['name'] ?? '', ENT_QUOTES, 'UTF-8') . '</b> 已通过审核并收录</div>';
    }
    if (isset ($_GET['all']) && csrf_check()) {
        $req = db_query("SELECT `id` FROM `lib` WHERE `type` = 'bk' AND `moder` = '0'");
        while ($res = $req->fetch()) {
            db_query("UPDATE `lib` SET `moder` = '1', `time` = ? WHERE `id` = ?", array ($realtime, $res['id']));
        }
        echo '<p>所有文章已通过审核并收录</p>';
    }
    $req = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'bk' AND `moder` = '0'");
    $total = $req->fetchColumn();
    if ($total > 0) {
        $req = db_query("SELECT * FROM `lib` WHERE `type` = 'bk' AND `moder` = '0' LIMIT " . $start . "," . $kmess);
        $i = 0;
        while ($res = $req->fetch()) {
            echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
            $vr = $res['time'] + $set_user['sdvig'] * 3600;
            $vr = date("Y-m-d H:i", $vr);
            $tx = $res['soft'];
            echo "<a href='index.php?id=" . $res['id'] . "'>" . htmlentities($res['name'], ENT_QUOTES, 'UTF-8') . "</a><br/>发布者：$res[avtor] ($vr)<br/>$tx <br/>";
            $nadir = $res['refid'];
            $pat = "";
            while ($nadir != "0") {
                $dnew = db_query("select `id`, `refid`, `text` from `lib` where type = 'cat' and id = ?", array ($nadir));
                $dnew1 = $dnew->fetch();
                if (!$dnew1)
                    break;
                $pat = "$dnew1[text]/$pat";
                $nadir = $dnew1['refid'];
            }
            $l = mb_strlen($pat);
            $pat1 = mb_substr($pat, 0, $l - 1);
            echo "[$pat1]<br/><a href='index.php?act=moder&amp;id=" . $res['id'] . "&amp;yes&amp;token=" . csrf_token() . "'> 通过</a></div>";
            ++$i;
        }
        echo '<div class="phdr">共计：' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=moder&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php" method="get"><input type="hidden" value="moder" name="act" /><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
        }
        echo '<p><a href="index.php?act=moder&amp;all&amp;token=' . csrf_token() . '">全部通过！</a><br />';
    }
    else {
        echo '<p>';
    }
}
else {
    echo "无权访问！<br/>";
}
echo '<a href="?">返回文库</a></p>';

?>