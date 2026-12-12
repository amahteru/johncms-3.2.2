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
    if (isset ($_POST['submit'])) {
        $scrname = $_FILES['screens']['name'] ?? '';
        $scsize = empty($_FILES['screens']['tmp_name']) ? false : @GetImageSize($_FILES['screens']['tmp_name']);
        $scwidth = $scsize[0] ?? 0;
        $scheight = $scsize[1] ?? 0;
        $ffot = strtolower($scrname);
        $dopras = array("gif", "jpg", "png");
        $img_types = array('gif' => IMAGETYPE_GIF, 'jpg' => IMAGETYPE_JPEG, 'png' => IMAGETYPE_PNG);
        if ($scrname != "") {
            $formfot = format($ffot);
            if (!in_array($formfot, $dopras) || !$scsize || $scsize[2] !== $img_types[$formfot]) {
                echo "上传截图时出错。<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            if ($scwidth > 320 || $scheight > 320) {
                echo "图片尺寸不能超过 320*320 px<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            if (!file_name_ok($scrname)) {
                echo "图片名称 " . check($scrname) . " 中包含非法字符<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            $filnam = "$adrfile[refid].$adrfile[name]";
            if ((move_uploaded_file($_FILES["screens"]["tmp_name"], "$screenroot/$filnam.$formfot")) == true) {
                $ch1 = "$filnam.$formfot";
                if ($adrfile['screen'] !== '' && $adrfile['screen'] !== $ch1 && is_file("$screenroot/$adrfile[screen]"))
                    unlink("$screenroot/$adrfile[screen]");
                @ chmod("$screenroot/$ch1", 0777);
                echo "截图上传成功！<br/>";
                db_query("update `download` set screen=? where id=?", array ($ch1, $file));
            }
        }
        if (!empty ($_POST['fail1'])) {
            $uploaddir = "$screenroot";
            $uploadedfile = $_POST['fail1'];
            if (strlen($uploadedfile) > 0) {
                $array = explode('file=', $uploadedfile);
                $tmp_name = $array [0];
                $filebase64 = $array [1] ?? '';
            }
            if (!file_name_ok($tmp_name)) {
                echo
                "文件名 <b>" . check($tmp_name) . "</b> 中包含非法字符<br/>仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br /><a href='?act=screen&amp;file="
                . $file . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            $ffot = strtolower($tmp_name);
            $dopras = array("gif", "jpg", "png");

            $formfot = format($ffot);
            if (!in_array($formfot, $dopras)) {
                echo "上传截图时出错。<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            if (strlen($filebase64) > 0) {
                $filnam = "$adrfile[refid].$adrfile[name]";
                $FileName = "$uploaddir/$filnam.$formfot";
                $filedata = base64_decode($filebase64);
                $sizsf = @getimagesizefromstring($filedata);
                if (!$sizsf || $sizsf[2] !== $img_types[$formfot] || $sizsf[0] > 320 || $sizsf[1] > 320) {
                    echo ($sizsf && $sizsf[2] === $img_types[$formfot] ? "图片尺寸不能超过 320*320 px" : "上传截图时出错。") . "<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ($adrfile['screen'] !== '' && $adrfile['screen'] !== "$filnam.$formfot" && is_file("$screenroot/$adrfile[screen]"))
                    unlink("$screenroot/$adrfile[screen]");
                $fid = @ fopen($FileName, "wb");
                if ($fid) {
                    if (flock($fid, LOCK_EX)) {
                        fwrite($fid, $filedata);
                        flock($fid, LOCK_UN);
                    }
                    fclose($fid);
                }
                if (file_exists($FileName) && filesize($FileName) == strlen($filedata)) {
                    echo '截图上传成功！<br/>';
                    $ch1 = "$filnam.$formfot";
                    db_query("update `download` set screen=? where id=?", array ($ch1, $file));
                }
                else {
                    echo '上传截图时出错<br/>';
                }
            }
        }
    }
    else {
        if (!empty ($adrfile['screen'])) {
            echo "更换截图<br/>";
        }
        else {
            echo "上传截图<br/>";
        }
        echo "<form action='?act=screen&amp;file=" . $file .
        "' method='post' enctype='multipart/form-data'>
         选择文件（最大 320*320）：<br/>
         <input type='file' name='screens'/><hr/>
Opera Mini 专用：<br/><input name='fail1' value =''/>&nbsp;<br/>
<a href='op:fileselect'>选择文件</a><hr/>
<input type='submit' name='submit' value='上传'/><br/>
         </form>";
    }
}
else {
    echo "无权访问！";
}
echo "&#187;<a href='?act=view&amp;file=" . $file . "'>返回文件</a><br/>";

?>