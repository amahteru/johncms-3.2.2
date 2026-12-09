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

require_once ("../incfiles/head.php");

if (!$set['mod_chat'])
    echo '<p><font color="#FF0000"><b>聊天室已关闭！</b></font></p>';

echo '<div class="phdr"><b>聊天室</b></div>';
$_SESSION['intim'] = '';
$q = db_query("select * from `chat` where type='r' order by realid ");
$i = 0;
while ($mass = $q->fetch()) {
    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
    echo '<a href="index.php?id=' . $mass['id'] . '">' . $mass['text'] . '</a> (' . wch($mass['id']) . ')</div>';
    ++$i;
}
echo '<div class="bmenu">大厅人数 (' . wch() . ')</div>';
echo '<p><a href="who.php">谁在聊天室？(' . wch(0, 1) . ')</a><br/>';
echo '<a href="index.php?act=moders&amp;id=' . $id . '">聊天室版主</a><br/>';
echo "<a href='../str/my_set.php?act=chat'>聊天室设置</a></p>";
require_once ('../incfiles/end.php');

?>