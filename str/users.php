<?php

define('_IN_JOHNCMS', 1);

$headmod = 'users';
$textl = 'Юзеры';
require_once("../incfiles/core.php");
require_once("../incfiles/head.php");

echo '<div class="phdr"><b>Список пользователей</b></div>';
$req = db_query("SELECT COUNT(*) FROM `users`");
$total = $req->fetchColumn();
$req = db_query("SELECT `id`, `name`, `sex`, `lastdate`, `datereg`, `status`, `rights`, `ip`, `browser`, `rights` FROM `users` WHERE `preg` = 1 ORDER BY `datereg` DESC LIMIT " . $start . ", " . $kmess);
$i = 0;
while ($res = $req->fetch()) {
    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
    echo show_user($res, 1, (($rights > 1) ? 2 : 0)) . '</div>';
    ++$i;
}
echo '<div class="phdr">Всего: ' . $total . '</div><p>';
if ($total > $kmess) {
    echo '<p>' . pagenav('users.php?', $start, $total, $kmess) . '</p>';
    echo '<p><form action="users.php" method="post"><input type="text" name="page" size="2"/><input type="submit" value="К странице &gt;&gt;"/></form></p>';
}
echo '<a href="users_search.php">Поиск пользователя</a><br /><a href="' . ($_SESSION['refsm'] ?? '') . '">Назад</a></p>';

require_once("../incfiles/end.php");

?>