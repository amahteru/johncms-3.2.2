<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
if ($rights == 4 || $rights >= 6) {
    if ($_GET['file'] == "") {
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
            if (preg_match('/[^a-z0-9.()+_-]/i', $scrname)) {
                echo "图片名称 $scrname 中包含非法字符<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            $filnam = "$adrfile[name]";
            if ($adrfile['screen'] !== '' && is_file("$screenroot/$adrfile[screen]"))
                unlink("$screenroot/$adrfile[screen]");
            if ((move_uploaded_file($_FILES["screens"]["tmp_name"], "$screenroot/$filnam.$formfot")) == true) {
                $ch1 = "$filnam.$formfot";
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
            if (preg_match('/[^a-z0-9.()+_-]/i', $tmp_name)) {
                echo
                "文件名 <b>$tmp_name</b> 中包含非法字符<br/>仅允许使用英文字母、数字及部分符号（ .()+_- ）<br /><a href='?act=screen&amp;file="
                . $file . "'>重试</a></div>";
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
                if ($adrfile['screen'] !== '' && is_file("$screenroot/$adrfile[screen]"))
                    unlink("$screenroot/$adrfile[screen]");
                $filnam = "$adrfile[name]";
                $FileName = "$uploaddir/$filnam.$formfot";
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
                    $sizsf = @GetImageSize("$FileName");
                    if (!$sizsf || $sizsf[2] !== $img_types[$formfot]) {
                        echo "上传截图时出错。<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                        unlink("$FileName");
                        require_once ('../incfiles/end.php');
                        exit;
                    }
                    $widthf = $sizsf[0];
                    $heightf = $sizsf[1];
                    if ($widthf > 320 || $heightf > 320) {
                        echo "图片尺寸不能超过 320*320 px<br/><a href='?act=screen&amp;file=" . $file . "'>重试</a><br/>";
                        unlink("$FileName");
                        require_once ('../incfiles/end.php');
                        exit;
                    }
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
适用于 Opera Mini：<br/><input name='fail1' value =''/>&nbsp;<br/>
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