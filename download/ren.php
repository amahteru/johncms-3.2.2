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
if ($rights == 4 || $rights >= 6) {
    if (empty ($_GET['cat'])) {
        echo "错误！<br /><a href='?'>返回下载区</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $cat = intval(trim($_GET['cat']));
    provcat($cat);
    $cat1 = db_query("select * from `download` where type = 'cat' and id = ?", array ($cat));
    $adrdir = $cat1->fetch();
    $namedir = "$adrdir[adres]/$adrdir[name]";
    if (isset ($_POST['submit'])) {
        if (!empty ($_POST['newrus'])) {
            $newrus = check(trim($_POST['newrus']));
        }
        else {
            $newrus = "$adrdir[text]";
        }

        if (db_query("update `download` set text=? where id=?", array ($newrus, $cat))) {
            echo "显示名称已修改<br/>";
        }
    }
    else {
        echo "<form action='?act=ren&amp;cat=" . $cat . "' method='post'>";
        echo "目录显示名称：<br/><input type='text' name='newrus' value='" . $adrdir['text'] . "'/><br/>";
        echo "<input type='submit' name='submit' value='编辑'/></form><br/>";
    }
}
else {
    echo "无权访问！";
}
echo "&#187;<a href='?cat=" . $cat . "'>返回文件夹</a><br/>";

?>