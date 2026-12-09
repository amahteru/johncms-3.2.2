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
require_once ("../incfiles/head.php");

if (($rights == 4 || $rights >= 6) && !empty ($_GET['cat']) && csrf_check()) {
    $cat = abs(intval($_GET['cat']));
    $delcat = db_query("select * from `download` where type = 'cat' and refid = ?", array ($cat));
    $delcat1 = $delcat->rowCount();
    if ($delcat1 == 0) {
        provcat($cat);
        $cat1 = db_query("select * from `download` where type = 'cat' and id = ?", array ($cat));
        $adrdir = $cat1->fetch();
        deletcat("$adrdir[adres]/$adrdir[name]");
        $files = db_query("SELECT `id`, `screen` FROM `download` WHERE `type` = 'file' AND `refid` = ?", array ($cat))->fetchAll();
        foreach ($files as $f) {
            if ($f['screen'] !== '' && is_file($screenroot . '/' . basename($f['screen'])))
                unlink($screenroot . '/' . basename($f['screen']));
            db_query("DELETE FROM `download` WHERE `type` = 'komm' AND `refid` = ?", array ($f['id']));
        }
        db_query("DELETE FROM `download` WHERE `type` = 'file' AND `refid` = ?", array ($cat));
        db_query("DELETE FROM `download` WHERE `type` = 'cat' AND `id` = ?", array ($cat));
        echo "目录已删除<br/>";
    }
}
echo "&#187;<a href='?'>返回分类</a><br/>";

?>