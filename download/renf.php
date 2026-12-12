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
require_once ("../incfiles/head.php");
if ($rights == 4 || $rights >= 6) {
    if (empty ($_GET['file'])) {
        echo "未选择文件<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $file = intval(trim($_GET['file']));
    $file1 = db_query("select * from `download` where type = 'file' and id = ?", array ($file));
    $file2 = $file1->rowCount();
    $adrfile = $file1->fetch();
    if (($file2 == 0) || (!is_file("$adrfile[adres]/$adrfile[name]"))) {
        echo "选择文件时出错<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $tf = format($adrfile['name']);
    $stn = pathinfo($adrfile['name'], PATHINFO_FILENAME);
    if (isset ($_POST['submit'])) {
        if (!empty ($_POST['newf'])) {
            $newf = check(trim($_POST['newf']));
        }
        else {
            $newf = $stn;
        }
        if (!file_name_ok($newf)) {
            echo
            "新文件名 <b>$newf</b> 中包含非法字符<br/>仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br /><a href='?act=renf&amp;file="
            . $file . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        $ch = "$newf.$tf";
        if ($ch !== $adrfile['name'] && file_exists("$adrfile[adres]/$ch")) {
            echo "错误：该文件夹中已存在同名文件<br/>";
        }
        elseif (rename("$adrfile[adres]/$adrfile[name]", "$adrfile[adres]/$ch")) {
            echo "文件已重命名<br/>";
            db_query("update `download` set name=? where id=?", array ($ch, $file));
        }
    }
    else {
        echo "<form action='?act=renf&amp;file=" . $file . "' method='post'>";
        echo "名称（不含扩展名）：<br/><input type='text' name='newf' value='" . htmlentities($stn, ENT_QUOTES, 'UTF-8') . "'/><br/>";
        echo "<input type='submit' name='submit' value='修改'/></form><br/>";
    }
}
else {
    echo "无权访问！";
}
echo "&#187;<a href='?act=view&amp;file=" . $file . "'>返回文件</a><br/>";

?>