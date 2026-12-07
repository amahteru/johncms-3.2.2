<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
if ($_GET['id'] == "") {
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
if ($_SESSION['rat'] == $id) {
    echo "您已经评过分了！<br/><a href='index.php?act=view&amp;file=" . $id . "'>返回文件</a><br/>";
    require_once ('../incfiles/end.php');
    exit;
}
$rat = intval(check($_POST['rat']));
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
echo "谢谢，您的评分已提交！<br/><a href='index.php?act=view&amp;file=" . $id . "'>返回文件</a><br/>";

?>