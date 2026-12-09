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

if (!$user_id || !empty($ban['1']) || !empty($ban['14'])) {
    header("location: index.php");
    exit;
}
if (empty ($_GET['id'])) {
    echo "错误！<br/><a href='index.php'>返回相册</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}

$old = ($rights > 0) ? 10 : 60;
if ($datauser['lastpost'] > ($realtime - $old)) {
    require_once ("../incfiles/head.php");
    echo '<p><b>防刷屏限制！</b><br />请等待 ' . $old . ' 秒<br/><br/><a href="index.php?id=' . $id . '">返回</a></p>';
    require_once ("../incfiles/end.php");
    exit;
}

$type = db_query("select * from `gallery` where id=?", array ($id));
$ms = $type->fetch();
if (($ms['type'] ?? null) != "al") {
    echo "错误！<br/><a href='index.php'>返回相册</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
$rz = db_query("select * from `gallery` where type='rz' and id=?", array ($ms['refid']));
$rz1 = $rz->fetch();
if ((!empty ($_SESSION['uid']) && $rz1['user'] == 1 && $ms['text'] == $login) || $rights >= 6) {
    $dopras = array("gif", "jpg", "png");
    $tff = implode(" ,", $dopras);
    $fotsize = $flsz / 5;
    echo "添加照片：<br/>允许的类型：$tff<br/>最大大小：$fotsize KB<br/><form action='index.php?act=load&amp;id=" . $id .
    "' method='post' enctype='multipart/form-data'>选择照片：<br/><input type='file' name='fail'/><hr/>Opera Mini 专用：<br/><input name='fail1' value =''/>&nbsp;<br/><a href='op:fileselect'>选择照片</a><hr/>说明：<br/><textarea name='text'></textarea><br/><input type='submit' value='上传'/><br/></form><a href='index.php?id="
    . $id . "'>返回</a><br/>";
}
else {
    header("location: index.php");
}

?>