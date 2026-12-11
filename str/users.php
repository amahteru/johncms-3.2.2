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

$headmod = 'users';
$textl = '用户列表';
require_once("../incfiles/core.php");
require_once("../incfiles/head.php");

echo '<div class="phdr"><b>用户列表</b></div>';
$req = db_query("SELECT COUNT(*) FROM `users` WHERE `preg` = 1");
$total = $req->fetchColumn();
$req = db_query("SELECT `id`, `name`, `sex`, `lastdate`, `datereg`, `status`, `rights`, `ip`, `browser`, `rights` FROM `users` WHERE `preg` = 1 ORDER BY `datereg` DESC LIMIT " . $start . ", " . $kmess);
$i = 0;
while ($res = $req->fetch()) {
    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
    echo show_user($res, 1, ($rights > 1 && $rights >= $res['rights'] ? 2 : 0)) . '</div>';
    ++$i;
}
echo '<div class="phdr">总计：' . $total . '</div><p>';
if ($total > $kmess) {
    echo '<p>' . pagenav('users.php?', $start, $total, $kmess) . '</p>';
    echo '<p><form action="users.php" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
}
echo '<a href="users_search.php">搜索用户</a><br /><a href="' . ($_SESSION['refsm'] ?? '') . '">返回</a></p>';

require_once("../incfiles/end.php");

?>