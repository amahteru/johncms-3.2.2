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

defined('_IN_JOHNCMS') or die('Error: restricted access');

$n = (isset($_GET['n']) && is_string($_GET['n'])) ? $_GET['n'] : '';
if ($n === '' || !preg_match('/^[0-9]+$/', $n)) {
    require_once ("../incfiles/head.php");
    echo "错误！<br/><a href='?'>返回论坛</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
if ($rights < 7) {
    $tid = strlen($n) > 10 ? intval(substr($n, 10)) : 0;
    if ($tid <= 0) {
        require_once ("../incfiles/head.php");
        echo "错误！<br/><a href='?'>返回论坛</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    $req_t = db_query("SELECT `type`, `close` FROM `forum` WHERE `id` = ? LIMIT 1", array ($tid));
    $res_t = $req_t->fetch();
    if (!$res_t || $res_t['type'] != 't' || $res_t['close'] == 1) {
        require_once ("../incfiles/head.php");
        echo '<div class="rmenu"><p>主题不存在或已删除！<br /><a href="?">返回论坛</a></p></div>';
        require_once ("../incfiles/end.php");
        exit;
    }
}
$a = array();
$b = array();
$o = opendir("temtemp");
while ($f = readdir($o)) {
    if ($f != "." && $f != ".." && $f != "index.php" && $f != ".htaccess") {
        $ff = format($f);
        $f1 = str_replace(".$ff", "", $f);
        $a[] = $f;
        $b[] = $f1;
    }
}
closedir($o);
$tt = count($a);
if (!in_array($n, $b, true)) {
    require_once ("../incfiles/head.php");
    echo "错误！<br/><a href='?'>返回论坛</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
for ($i = 0; $i < $tt; $i++) {
    $tf = format($a[$i]);
    $tf1 = str_replace(".$tf", "", $a[$i]);
    if ($n === $tf1) {
        header("Location: temtemp/" . $a[$i]);
        exit;
    }
}

?>