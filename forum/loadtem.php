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

$n = $_GET['n'] ?? '';
$file = ctype_digit($n) ? glob('temtemp/' . $n . '.*') : false;
if (!$file) {
    require_once ("../incfiles/head.php");
    echo "错误！<br/><a href='?'>返回论坛</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
if ($rights < 7) {
    $req_t = db_query("SELECT `type`, `close` FROM `forum` WHERE `id` = ? LIMIT 1", array (intval(substr($n, 10))));
    $res_t = $req_t->fetch();
    if (!$res_t || $res_t['type'] != 't' || $res_t['close'] == 1) {
        require_once ("../incfiles/head.php");
        echo '<div class="rmenu"><p>主题不存在或已删除！<br /><a href="?">返回论坛</a></p></div>';
        require_once ("../incfiles/end.php");
        exit;
    }
}
header("Location: " . $file[0]);

?>