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
    $cat = !empty ($_GET['cat']) ? intval(trim($_GET['cat'])) : 0;
    if (isset ($_POST['submit'])) {
        if (empty ($cat)) {
            $cat = 0;
            $droot = $loadroot;
        }
        else {
            $cat = intval(trim($cat));
            provcat($cat);
            $cat1 = db_query("select * from `download` where type = 'cat' and id = ?", array ($cat));
            $adrdir = $cat1->fetch();
            $droot = "$adrdir[adres]/$adrdir[name]";
        }
        $drn = trim($_POST['drn'] ?? '');
        $rusn = check(trim($_POST['rusn'] ?? ''));
        $mk = preg_match('/^[a-zA-Z0-9_-][a-zA-Z0-9_.-]*$/', $drn) && mkdir("$droot/$drn", 0777);
        if ($mk == true) {
            chmod("$droot/$drn", 0777);
            echo "文件夹已创建<br/>";
            db_query("insert into `download` values(0,?,?,?,?,'cat','','','',?,'')", array ($cat, $droot, $realtime, $drn, $rusn));
            $categ = db_query("select * from `download` where type = 'cat' and name=? and refid = ?", array ($drn, $cat));
            $newcat = $categ->fetch();
            echo "&#187;<a href='?cat=" . $newcat['id'] . "'>进入文件夹</a><br/>";
        }
        else {
            echo "错误<br/>";
        }
    }
    else {
        echo "<form action='?act=makdir&amp;cat=" . $cat .
        "' method='post'>
         文件夹名称：<br/>
         <input type='text' name='drn'/><br/>
         显示名称：<br/>
         <input type='text' name='rusn'/><br/>

         <input type='submit' name='submit' value='创建'/><br/>
         </form>";
    }
}
else {
    echo "无权访问！<br/>";
}
echo "&#187;<a href='?'>返回分类</a><br/>";

?>