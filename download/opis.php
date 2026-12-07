<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
if ($rights == 4 || $rights >= 6) {
    if ($_GET['file'] == "") {
        echo "未选择文件<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $file = intval($_GET['file']);
    $file1 = db_query("SELECT * FROM `download` WHERE `type` = 'file' AND `id` = ?", array ($file));
    $file2 = $file1->rowCount();
    $adrfile = $file1->fetch();
    if (($file1 == 0) || (!is_file("$adrfile[adres]/$adrfile[name]"))) {
        echo "选择文件时出错<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $stt = "$adrfile[text]";
    if (isset ($_POST['submit'])) {
        $newt = check(trim($_POST['newt']));
        db_query("update `download` set `text`=? where `id`=?", array ($newt, $file));
        echo "描述已修改 <br/>";
    }
    else {
        $str = str_replace("<br/>", "\r\n", $adrfile['text']);
        echo "<form action='?act=opis&amp;file=" . $file . "' method='post'>";
        echo '描述：<br/><textarea cols="20" rows="4" name="newt">' . $str . '</textarea><br/>';
        echo "<input type='submit' name='submit' value='修改'/></form><br/>";
    }
}
else {
    echo "无权访问！";
}
echo "&#187;<a href='?act=view&amp;file=" . $file . "'>返回文件</a><br/>";

?>