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

$fil = db_query("select * from `download` where id=?", array ($id));
$mas = $fil->fetch();
if (!empty ($mas['name'])) {
    if (file_exists("$mas[adres]/$mas[name]")) {
        $sc = (int)$mas['ip'] + 1;
        db_query("update `download` set ip = ? where id = ?", array ($sc, $id));
        $_SESSION['upl'] = "";
        header("location: $mas[adres]/" . rawurlencode($mas['name']));
    }
}
else {
    require_once ("../incfiles/head.php");
    echo "错误！<br/>&#187;<a href='?'>返回分类</a><br/>";
}

?>