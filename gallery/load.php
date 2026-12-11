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

if (!$user_id || !empty($ban['1']) || !empty($ban['14'])) {
    header("location: index.php");
    exit;
}
if (empty ($_GET['id'])) {
    echo "错误！<br/><a href='index.php'>返回相册</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
$flood = antiflood();
if ($flood){
    require_once ('../incfiles/head.php');
    echo display_error('您上传图片过于频繁<br />请等待 ' . $flood . ' 秒', '<a href="index.php?id=' . $id . '">返回</a>');
    require_once ('../incfiles/end.php');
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
    $text = check($_POST['text'] ?? '');
    $dopras = array("gif", "jpg", "png");
    $img_types = array ('gif' => IMAGETYPE_GIF, 'jpg' => IMAGETYPE_JPEG, 'png' => IMAGETYPE_PNG);
    $tff = implode(" ,", $dopras);
    $ftsz = $flsz / 5;
    $fname = $_FILES['fail']['name'] ?? '';
    $fsize = $_FILES['fail']['size'] ?? 0;
    if ($fname != "") {
        $ffail = strtolower($fname);
        $formfail = format($ffail);
        if ((preg_match("/\.php/i", $ffail)) or (preg_match("/\.pl/i", $fname)) or ($fname == ".htaccess")) {
            echo "禁止上传此类型的文件。<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if ($fsize >= 1024 * $ftsz) {
            echo "文件大小超过 $ftsz KB<br/>
<a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!in_array($formfail, $dopras)) {
            echo "仅允许上传以下类型的文件：{$tff}！<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!file_name_ok($fname)) {
            echo "图片名称 $fname 包含非法字符<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        $info = @getimagesize($_FILES['fail']['tmp_name']);
        if (!$info || $info[2] !== $img_types[$formfail] || !@imagecreatefromstring(file_get_contents($_FILES['fail']['tmp_name']))) {
            echo "文件不是有效的图片<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (file_exists("foto/$fname")) {
            $fname = "$realtime.$fname";
        }
        if ((move_uploaded_file($_FILES["fail"]["tmp_name"], "foto/$fname")) == true) {
            $ch = $fname;
            @ chmod("foto/$ch", 0777);
            echo "照片上传成功！<br/><a href='index.php?id=" . $id . "'>返回相册集</a><br/>";
            db_query("insert into `gallery` values(0,?,?,'ft',?,?,?,'','','')", array ($id, $realtime, $login, $text, $ch));
            db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
        }
        else {
            echo "照片上传失败<br/><a href='index.php?id=" . $id . "'>返回相册集</a><br/>";
        }
    }
    if (!empty ($_POST['fail1'])) {
        $uploadedfile = $_POST['fail1'];
        if (strlen($uploadedfile) > 0) {
            $array = explode('file=', $uploadedfile);
            $tmp_name = $array [0];
            $filebase64 = $array [1] ?? '';
        }
        $ffail = strtolower($tmp_name);
        $fftip = format($ffail);
        if ((preg_match("/\.php/i", $ffail)) or (preg_match("/\.pl/i", $tmp_name)) or ($tmp_name == ".htaccess")) {
            echo "禁止上传此类型的文件。<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (strlen(base64_decode($filebase64)) >= 1024 * $ftsz) {
            echo "文件大小超过 $ftsz KB<br/>
<a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!in_array($fftip, $dopras)) {
            echo "仅允许上传以下类型的文件：{$tff}！<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!file_name_ok($tmp_name)) {
            echo "图片名称 $tmp_name 包含非法字符<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (strlen($filebase64) > 0) {
            $info = @getimagesizefromstring(base64_decode($filebase64));
            if (!$info || $info[2] !== $img_types[$fftip] || !@imagecreatefromstring(base64_decode($filebase64))) {
                echo "文件不是有效的图片<br/><a href='index.php?act=upl&amp;id=" . $id . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            if (file_exists("foto/$tmp_name")) {
                $tmp_name = "$realtime.$tmp_name";
            }

            $FileName = "foto/$tmp_name";
            $filedata = base64_decode($filebase64);
            $fid = @ fopen($FileName, "wb");

            if ($fid) {
                if (flock($fid, LOCK_EX)) {
                    fwrite($fid, $filedata);
                    flock($fid, LOCK_UN);
                }
                fclose($fid);
            }
            if (file_exists($FileName) && filesize($FileName) == strlen($filedata)) {
                echo "照片上传成功！<br/><a href='index.php?id=" . $id . "'>返回相册集</a><br/>";
                $ch = "$tmp_name";
                db_query("insert into `gallery` values(0,?,?,'ft',?,?,?,'','','')", array ($id, $realtime, $login, $text, $ch));
                db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
            }
            else {
                echo "照片上传失败<br/><a href='index.php?id=" . $id . "'>返回相册集</a><br/>";
            }
        }
    }
}
else {
    header("location: index.php");
}

?>