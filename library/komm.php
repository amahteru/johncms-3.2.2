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
    echo '<p>Не выбрана статья<br/><a href="index.php">В библиотеку</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
if (!$set['mod_lib_comm'] && $rights < 7) {
    echo '<p>Комментарии закрыты<br/><a href="index.php">В библиотеку</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
// Запрос имени статьи
$req = db_query("SELECT `name` FROM `lib` WHERE `type` = 'bk' AND `id` = ? LIMIT 1", array ($id));
if ($req->rowCount() != 1) {
    // если статья не существует, останавливаем скрипт
    echo '<p>Не выбрана статья<br/><a href="index.php">К категориям</a></p>';
    require_once ('../incfiles/end.php');
    exit;
}
$article = $req->fetch();
// Запрос числа каментов
$req = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'komm' AND `refid` = ?", array ($id));
$countm = $req->fetchColumn();
echo '<div class="phdr">Комментируем статью:<br /><b>' . htmlentities($article['name'], ENT_QUOTES, 'UTF-8') . '</b></div>';
if ($user_id && empty($ban['1']) && empty($ban['10'])) {
    echo '<div class="gmenu"><a href="index.php?act=addkomm&amp;id=' . $id . '">Написать</a></div>';
}
// Запрос списка комментариев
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
    $vr1 = date("d.m.Y / H:i", $vr);
    switch ($mass1['rights']) {
        case 7 :
            echo ' Adm ';
            break;
        case 6 :
            echo ' Smd ';
            break;
        case 5 :
            echo ' Mod ';
            break;
        case 1 :
            echo ' Kil ';
            break;
    }
    $ontime = $mass1['lastdate'];
    $ontime2 = $ontime + 300;
    if ($realtime > $ontime2) {
        echo '<font color="#FF0000"> [Off]</font>';
    }
    else {
        echo '<font color="#00AA00"> [ON]</font>';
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
        echo long2ip($mass['ip']) . " - $mass[soft]<br/><a href='index.php?act=del&amp;id=" . $mass['id'] . "'>(Удалить)</a>";
    }
    echo '</div>';
    ++$i;
}
echo '<div class="phdr">Всего каментов: ' . $countm . '</div>';
// Навигация по страницам
if ($countm > $kmess) {
    echo '<p>' . pagenav('index.php?act=komm&amp;id=' . $id . '&amp;', $start, $countm, $kmess) . '</p>';
    echo '<p><form action="index.php" method="get"><input type="hidden" name="act" value="komm"/><input type="hidden" name="id" value="' . $id .
    '"/><input type="text" name="page" size="2"/><input type="submit" value="К странице &gt;&gt;"/></form></p>';
}

echo '<p><a href="?id=' . $id . '">К статье</a></p>';

?>