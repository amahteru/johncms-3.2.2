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
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check() || empty($_GET['id'])) {
    echo "错误<br/><a href='index.php?'>返回分类</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$id = intval(trim($_GET['id']));
$typ = db_query("select * from `download` where id=?", array ($id));
$ms = $typ->fetch();
if (($ms['type'] ?? null) != "file") {
    echo "错误<br/><a href='index.php?'>返回分类</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
if (($_SESSION['rat'] ?? null) == $id) {
    echo "您已经评价过此文件！<br/><a href='index.php?act=view&amp;file=" . $id . "'>返回文件</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$rat = intval($_POST['rat'] ?? 0);
if ($rat < 1 || $rat > 10) {
    echo "错误<br/><a href='index.php?act=view&amp;file=" . $id . "'>返回文件</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
if (!empty ($ms['soft'])) {
    $rt = explode(",", $ms['soft']);
    $rt1 = $rt[0] + $rat;
    $rt2 = $rt[1] + 1;
    $rat1 = "$rt1,$rt2";
}
else {
    $rat1 = "$rat,1";
}
$_SESSION['rat'] = $id;
db_query("update `download` set soft = ? where id = ?", array ($rat1, $id));
echo "感谢您的评价！<br/><a href='index.php?act=view&amp;file=" . $id . "'>返回文件</a><br/>";

?>