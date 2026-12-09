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

if (!$id) {
    echo '<p>未选择文章<br/><a href="index.php">返回文库</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
if (!$set['mod_lib_comm'] && $rights < 7) {
    echo '<p>评论已关闭<br/><a href="index.php">返回文库</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
$req = db_query("SELECT `name`, `moder`, `avtor` FROM `lib` WHERE `type` = 'bk' AND `id` = ? LIMIT 1", array ($id));
$article = $req->fetch();
if (!$article || (!$article['moder'] && $rights != 5 && $rights < 6 && (!$user_id || $article['avtor'] !== $login))) {
    echo '<p>未选择文章<br/><a href="index.php">返回分类</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
$req = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'komm' AND `refid` = ?", array ($id));
$countm = $req->fetchColumn();
echo '<div class="phdr">文章评论：<br /><b>' . htmlentities($article['name'], ENT_QUOTES, 'UTF-8') . '</b></div>';
if ($user_id && empty($ban['1']) && empty($ban['10'])) {
    echo '<div class="gmenu"><a href="index.php?act=addkomm&amp;id=' . $id . '">发表评论</a></div>';
}
$mess = db_query("SELECT * FROM `lib` WHERE `type` = 'komm' AND `refid` = ? ORDER BY `time` DESC LIMIT " . $start . "," . $kmess, array ($id));
$i = 0;
while ($mass = $mess->fetch()) {
    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
    $uz = db_query("select * from `users` where name=?", array (check($mass['avtor'])));
    $mass1 = $uz->fetch();
    if ((!empty ($_SESSION['uid'])) && ($_SESSION['uid'] != $mass1['id'])) {
        echo "<a href='../str/anketa.php?id=" . $mass1['id'] . "'>$mass[avtor]</a>";
    }
    else {
        echo $mass['avtor'];
    }
    $vr = $mass['time'] + $set_user['sdvig'] * 3600;
    $vr1 = date("Y-m-d H:i", $vr);
    switch ($mass1['rights']) {
        case 7 :
            echo ' [管理] ';
            break;
        case 6 :
            echo ' [超版] ';
            break;
        case 5 :
            echo ' [文库版主] ';
            break;
        case 1 :
            echo ' [执法] ';
            break;
    }
    $ontime = $mass1['lastdate'];
    $ontime2 = $ontime + 300;
    if ($realtime > $ontime2) {
        echo '<font color="#FF0000"> [离线]</font>';
    }
    else {
        echo '<font color="#00AA00"> [在线]</font>';
    }
    echo "($vr1)<br/>";
    if ($set_user['smileys']) {
        $tekst = smileys($mass['text'], ($mass1['rights'] ?? null) >= 1 ? 1 : 0);
    }
    else {
        $tekst = $mass['text'];
    }
    echo "$tekst<br/>";
    if ($rights == 5 || $rights >= 6) {
        echo htmlspecialchars($mass['ip'], ENT_QUOTES, 'UTF-8') . " - $mass[soft]<br/><a href='index.php?act=del&amp;id=" . $mass['id'] . "&amp;yes&amp;token=" . csrf_token() . "'>(删除)</a>";
    }
    echo '</div>';
    ++$i;
}
echo '<div class="phdr">评论总数：' . $countm . '</div>';
if ($countm > $kmess) {
    echo '<p>' . pagenav('index.php?act=komm&amp;id=' . $id . '&amp;', $start, $countm, $kmess) . '</p>';
    echo '<p><form action="index.php" method="get"><input type="hidden" name="act" value="komm"/><input type="hidden" name="id" value="' . $id .
    '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
}

echo '<p><a href="?id=' . $id . '">返回文章</a></p>';

?>