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
if (($rights == 4 || $rights >= 6) && csrf_check()) {
    $dropen = opendir("$loadroot");
    while (($file1 = readdir($dropen))) {
        if ($file1 != "." && $file1 != ".." && $file1 != "index.php") {
            $drt = array();
            $ob = db_query("select * from `download` where type = 'cat' and refid = ''  ");
            while ($ob1 = $ob->fetch()) {
                $drt[] = $ob1['name'];
            }
            if (!in_array($file1, $drt)) {
                if (is_dir("$loadroot/$file1")) {
                    db_query("insert into `download` values(0,'',?,?,?,'cat','','','',?,'')", array ($loadroot, $realtime, $file1, $file1));
                }
            }
            $drt = array();
        }
    }
    $obn = db_query("select * from `download` where type = 'cat' ");
    while ($obn1 = $obn->fetch()) {
        $dirop = "$obn1[adres]/$obn1[name]";
        if (is_dir("$dirop")) {
            $diropen = opendir("$dirop");

            while (($file = readdir($diropen))) {
                if ($file != "." && $file != ".." && $file != "index.php") {
                    $pap = "$obn1[adres]/$obn1[name]";
                    $fod = array();
                    $obn2 = db_query("select * from `download` where name = ? and adres = ? ", array (check(trim($file)), $pap));

                    while ($obndir = $obn2->fetch()) {
                        $fod[] = $obndir['name'];
                    }
                    if (!in_array($file, $fod)) {
                        if (is_dir("$dirop/$file")) {
                            db_query("insert into `download` values(0,?,?,?,?,'cat','','','',?,'')", array ($obn1['id'], $pap, $realtime, $file, $file));
                        }
                        if (is_file("$dirop/$file")) {
                            db_query("insert into `download` values(0,?,?,?,?,'file','','0','','','')", array ($obn1['id'], $pap, $realtime, $file));
                        }
                    }
                    $fod = array();
                }
            }
        }
    }
    $dres = db_query("select * from `download` where type = 'cat' and time = ? ", array ($realtime));
    $totald = $dres->rowCount();
    $fres = db_query("select * from `download` where type = 'file' and time = ? ", array ($realtime));
    $totalf = $fres->rowCount();
    $deld = db_query("select * from `download` where type = 'cat' ");
    $idd = 0;
    while ($deld1 = $deld->fetch()) {
        if (!is_dir("$deld1[adres]/$deld1[name]")) {
            db_query("delete from `download` where id=? LIMIT 1", array ($deld1['id']));
            $idd = $idd + 1;
        }
    }
    $delf = db_query("select * from `download` where type = 'file' ");
    $idf = 0;
    while ($delf1 = $delf->fetch()) {
        if (!is_file("$delf1[adres]/$delf1[name]")) {
            db_query("delete from `download` where id=? LIMIT 1", array ($delf1['id']));
            $idf = $idf + 1;
        }
    }
    echo "数据库已更新<br/>新增 $totald 个文件夹和 $totalf 个文件<br/>
删除 $idd 个文件夹和 $idf 个文件<br/>";
    if ($totald != 0 || $totalf != 0) {
        echo "<a href='?act=refresh&amp;token=" . csrf_token() . "'>继续刷新</a><br/>";
    }
}
else {
    echo "无权访问！<br/>";
}
echo "&#187;<a href='?'>返回分类</a><br/>";

?>