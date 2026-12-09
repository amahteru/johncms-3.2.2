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

echo '<div class="phdr"><b>最新文章</b></div>';
$old = $realtime - (3 * 24 * 3600);
$req = db_query("SELECT COUNT(*) FROM `lib` WHERE `time` > ? AND `type` = 'bk' AND `moder` = '1'", array ($old));
$total = $req->fetchColumn();
if ($total > 0) {
    $req = db_query("SELECT * FROM `lib` WHERE `time` > ? AND `type` = 'bk' AND `moder` = '1' ORDER BY `time` DESC LIMIT " . $start . "," . $kmess, array ($old));
    $i = 0;
    while ($newf = $req->fetch()) {
        echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
        $vr = $newf['time'] + $set_user['sdvig'] * 3600;
        $vr = date("Y-m-d H:i", $vr);
        echo '<b><a href="?id=' . $newf['id'] . '">' . htmlentities($newf['name'], ENT_QUOTES, 'UTF-8') . '</a></b><br/>';
        echo htmlentities($newf['announce'], ENT_QUOTES, 'UTF-8') . '<br />';
        echo '发布者：' . $newf['avtor'] . ' (' . $vr . ')<br/>';
        $nadir = $newf['refid'];
        $dirlink = $nadir;
        $pat = "";
        while ($nadir != "0") {
            $dnew = db_query("select * from `lib` where type = 'cat' and id = ?", array ($nadir));
            $dnew1 = $dnew->fetch();
            if (!$dnew1)
                break;
            $pat = $dnew1['text'] . '/' . $pat;
            $nadir = $dnew1['refid'];
        }
        $l = mb_strlen($pat);
        $pat1 = mb_substr($pat, 0, $l - 1);
        echo '[<a href="index.php?id=' . $dirlink . '">' . $pat1 . '</a>]</div>';
        ++$i;
    }
    echo '<div class="phdr">共计：' . $total . '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('index.php?act=new&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php" method="get"><input type="hidden" name="act" value="new"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
    }
}
else {
    echo '<p>近三天暂无新文章</p>';
}
echo '<p><a href="index.php">返回文库</a></p>';

?>