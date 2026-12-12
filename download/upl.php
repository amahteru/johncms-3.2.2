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
$cat = 0;
if ($rights == 4 || $rights >= 6) {
    if (empty ($_POST['cat'])) {
        $loaddir = $loadroot;
    }
    else {
        $cat = intval(trim($_POST['cat']));
        provcat($cat);
        $cat1 = db_query("select * from `download` where type = 'cat' and id = ?", array ($cat));
        $adrdir = $cat1->fetch();
        $loaddir = "$adrdir[adres]/$adrdir[name]";
    }
    $opis = check(trim($_POST['opis'] ?? ''));
    $fname = $_FILES['fail']['name'] ?? '';
    $fsize = $_FILES['fail']['size'] ?? 0;
    $scrname = $_FILES['screens']['name'] ?? '';
    $scsize = empty($_FILES['screens']['tmp_name']) ? false : @GetImageSize($_FILES['screens']['tmp_name']);
    $scwidth = $scsize[0] ?? 0;
    $scheight = $scsize[1] ?? 0;
    $ftip = format($fname);
    $ffot = strtolower($scrname);
    $dopras = array("gif", "jpg", "png");
    $img_types = array('gif' => IMAGETYPE_GIF, 'jpg' => IMAGETYPE_JPEG, 'jpeg' => IMAGETYPE_JPEG, 'png' => IMAGETYPE_PNG);
    if ($fname != "") {
        if (empty ($_POST['newname'])) {
            $newname = $ftip === '' ? $fname : substr($fname, 0, -strlen($ftip) - 1);
        }
        else {
            $newname = check(trim($_POST['newname']));
        }
        if ($scrname != "") {
            $formfot = format($ffot);
            if (!in_array($formfot, $dopras) || !$scsize || $scsize[2] !== $img_types[$formfot]) {
                echo "上传截图时出错。<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
        }
        if ($scwidth > 320 || $scheight > 320) {
            echo "图片尺寸不能超过 320*320 px<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if ($scrname != "" && !file_name_ok($scrname)) {
            echo "图片名称 " . check($scrname) . " 中包含非法字符<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if ($fsize >= 1024 * $flsz) {
            echo "文件大小超过 $flsz KB<br/>
<a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!file_name_ok($fname)) {
            echo
            "文件名 <b>" . check($fname) . "</b> 中包含非法字符<br/>仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br /><a href='?act=select&amp;cat="
            . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!file_name_ok($newname)) {
            echo
            "新文件名 <b>$newname</b> 中包含非法字符<br/>仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br /><a href='?act=select&amp;cat="
            . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!download_name_ok($newname, $ftip)) {
            echo "不允许上传此类型的文件。<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (file_exists("$loaddir/$newname.$ftip")) {
            echo "错误：该文件夹中已存在同名文件<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (isset($img_types[$ftip])) {
            $finfo = empty($_FILES['fail']['tmp_name']) ? false : @getimagesize($_FILES['fail']['tmp_name']);
            if (!$finfo || $finfo[2] !== $img_types[$ftip]) {
                echo "不允许上传此类型的文件。<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
        }
        if (!empty($_FILES['screens']['tmp_name']) && (move_uploaded_file($_FILES["screens"]["tmp_name"], "$screenroot/$cat.$newname.$ftip.$formfot")) == true) {
            $ch1 = "$cat.$newname.$ftip.$formfot";
            @ chmod("$screenroot/$ch1", 0777);
            echo "截图上传成功！<br/>";
        }
        $newname = "$newname.$ftip";
        if ((move_uploaded_file($_FILES["fail"]["tmp_name"], "$loaddir/$newname")) == true) {
            $ch = $newname;
            @ chmod("$loaddir/$ch", 0777);
            echo "文件上传成功！<br/>";
            db_query("insert into `download` values(0,?,?,?,?,'file','','0','',?,?)", array ($cat, $loaddir, $realtime, $ch, $opis, $ch1 ?? ''));
        }
        else {
            echo "上传文件时出错<br/>";
        }
    }
    if (!empty ($_POST['fail1'])) {
        $uploadedfile = $_POST['fail1'];
        if (strlen($uploadedfile) > 0) {
            $array = explode('file=', $uploadedfile);
            $tmp_name = $array [0];
            $filebase64 = $array [1] ?? '';
        }
        $ftip = format($tmp_name);
        if (empty ($_POST['newname'])) {
            $newname = $ftip === '' ? $tmp_name : substr($tmp_name, 0, -strlen($ftip) - 1);
        }
        else {
            $newname = check(trim($_POST['newname']));
        }
        $uploaddir = "$loaddir";
        if (!file_name_ok($tmp_name)) {
            echo
            "文件名 <b>" . check($tmp_name) . "</b> 中包含非法字符<br/>仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br /><a href='?act=select&amp;cat="
            . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!file_name_ok($newname)) {
            echo
            "新文件名 <b>$newname</b> 中包含非法字符<br/>仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br /><a href='?act=select&amp;cat="
            . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!download_name_ok($newname, $ftip)) {
            echo "不允许上传此类型的文件。<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (file_exists("$loaddir/$newname.$ftip")) {
            echo "错误：该文件夹中已存在同名文件<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!empty ($_POST['screens1'])) {
            $uploaddir1 = "$screenroot";
            $uploadedfile1 = $_POST['screens1'];
            if (strlen($uploadedfile1) > 0) {
                $array1 = explode('file=', $uploadedfile1);
                $tmp_name1 = $array1[0];
                $filebas64 = $array1[1] ?? '';
            }
            if (!file_name_ok($tmp_name1)) {
                echo
                "文件名 <b>" . check($tmp_name1) . "</b> 中包含非法字符<br/>仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br /><a href='?act=select&amp;cat="
                . $cat . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            $ffot = strtolower($tmp_name1);
            $dopras = array("gif", "jpg", "png");

            $formfot = format($ffot);
            if (!in_array($formfot, $dopras)) {
                echo "上传截图时出错。<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            if (strlen($filebas64) > 0) {
                $FileName1 = "$uploaddir1/$cat.$newname.$ftip.$formfot";
                $filedata1 = base64_decode($filebas64);
                $fid1 = @ fopen($FileName1, "wb");
                if ($fid1) {
                    if (flock($fid1, LOCK_EX)) {
                        fwrite($fid1, $filedata1);
                        flock($fid1, LOCK_UN);
                    }
                    fclose($fid1);
                }
                if (file_exists($FileName1) && filesize($FileName1) == strlen($filedata1)) {
                    $sizsf = @GetImageSize("$FileName1");
                    if (!$sizsf || $sizsf[2] !== $img_types[$formfot]) {
                        echo "上传截图时出错。<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
                        unlink("$FileName1");
                        require_once ('../incfiles/end.php');
                        exit;
                    }
                    $widthf = $sizsf[0];
                    $heightf = $sizsf[1];
                    if ($widthf > 320 || $heightf > 320) {
                        echo "图片尺寸不能超过 320*320 px<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
                        unlink("$FileName1");
                        require_once ('../incfiles/end.php');
                        exit;
                    }
                    echo '截图上传成功！<br/>';

                    $ch1 = "$cat.$newname.$ftip.$formfot";

                }
                else {
                    echo '上传截图时出错<br/>';
                }
            }
        }
        if (strlen($filebase64) > 0) {
            $FileName = "$uploaddir/$newname.$ftip";
            $filedata = base64_decode($filebase64);
            if (isset($img_types[$ftip])) {
                $finfo = @getimagesizefromstring($filedata);
                if (!$finfo || $finfo[2] !== $img_types[$ftip]) {
                    echo "不允许上传此类型的文件。<br/><a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
            }
            $fid = @ fopen($FileName, "wb");
            if ($fid) {
                if (flock($fid, LOCK_EX)) {
                    fwrite($fid, $filedata);
                    flock($fid, LOCK_UN);
                }
                fclose($fid);
            }
            if (file_exists($FileName) && filesize($FileName) == strlen($filedata)) {
                $siz = filesize("$FileName");
                $siz = round($siz / 1024, 2);
                if ($siz >= $flsz) {
                    echo "文件大小超过 $flsz KB<br/>
<a href='?act=select&amp;cat=" . $cat . "'>重试</a><br/>";
                    unlink("$FileName");
                    require_once ('../incfiles/end.php');
                    exit;
                }
                echo '文件上传成功！<br/>';

                $ch = "$newname.$ftip";
                db_query("insert into `download` values(0,?,?,?,?,'file','','0','',?,?)", array ($cat, $loaddir, $realtime, $ch, $opis, $ch1 ?? ''));
            }
            else {
                echo '上传文件时出错<br/>';
            }
        }
    }
}
else {
    echo "无权访问！";
}
echo "&#187;<a href='?cat=" . $cat . "'>返回文件夹</a><br/>";

?>