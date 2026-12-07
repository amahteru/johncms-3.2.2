<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 5 || $rights >= 6) {
    if ($_GET['id'] == "") {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval(trim($_GET['id']));
    $typ = db_query("select * from `lib` where id=?", array ($id));
    $ms = $typ->fetch();
    if ($id != 0 && $ms['type'] != "cat") {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if ($ms['ip'] == 0) {
        if (isset ($_POST['submit'])) {
            if (empty ($_POST['name'])) {
                echo "您未输入标题！<br/><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            $name = mb_substr($_POST['name'], 0, 50);
            $fname = $_FILES['fail']['name'];
            $ftip = format($fname);
            $ftip = strtolower($ftip);
            if ($fname != "") {
                if (preg_match('/[^a-z0-9.()+_-]/i', $fname)) {
                    echo
                    "文件名 <b>$fname</b> 中包含不允许的字符<br/>仅允许使用英文字母、数字及部分符号 ( .()+_- )<br /><a href='index.php?act=load&amp;id="
                    . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ((preg_match("/.php/i", $fname)) or (preg_match("/.pl/i", $fname)) or ($fname == ".htaccess")) {
                    echo "禁止上传此类型的文件。<br/><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ($ftip != "txt") {
                    echo "这不是 .txt 文本文件。<br/><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ((move_uploaded_file($_FILES["fail"]["tmp_name"], "temp/$fname")) == true) {
                    $ch = $fname;
                    @ chmod("$ch", 0777);
                    @ chmod("temp/$ch", 0777);
                    $txt = file_get_contents("temp/$ch");
                    if (mb_check_encoding($txt, 'UTF-8')) {
                    }
                    elseif (mb_check_encoding($txt, 'windows-1251')) {
                        $txt = iconv("windows-1251", "UTF-8", $txt);
                    }
                    elseif (mb_check_encoding($txt, 'KOI8-R')) {
                        $txt = iconv("KOI8-R", "UTF-8", $txt);
                    }
                    else {
                        echo "文件编码无法识别！<br /><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                        require_once ('../incfiles/end.php');
                        exit;
                    }
                    if (!empty ($_POST['anons'])) {
                        $anons = mb_substr($_POST['anons'], 0, 100);
                    }
                    else {
                        $anons = mb_substr($txt, 0, 100);
                    }
                    db_query("insert into `lib` set
							`refid`=?,
							`time`=?,
							`type`='bk',
							`name`=?,
							`announce`=?,
							`avtor`=?,
							`text`=?,
							`ip`=?,
							`soft`=?,
							`moder`='1'", array ($id, $realtime, $name, $anons, $login, $txt, $ipl, $agn));
                    unlink("temp/$ch");
                    $cid = $db->lastInsertId();
                    echo "文章已添加<br/><a href='index.php?id=" . $cid . "'>查看文章</a><br/>";
                }
                else {
                    echo "上传出错<br/><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
            }
            if (!empty ($_POST['fail1'])) {
                $libedfile = $_POST['fail1'];
                if (strlen($libedfile) > 0) {
                    $array = explode('file=', $libedfile);
                    $tmp_name = $array [0];
                    $filebase64 = $array [1] ?? '';
                }
                $ftip = strtolower(format($tmp_name));
                if (preg_match('/[^a-z0-9.()+_-]/i', $tmp_name)) {
                    echo
                    "文件名 <b>$fname</b> 中包含不允许的字符<br/>仅允许使用英文字母、数字及部分符号 ( .()+_- )<br /><a href='index.php?act=load&amp;id="
                    . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ((preg_match("/.php/i", $fname)) or (preg_match("/.pl/i", $tmp_name)) or ($fname == ".htaccess")) {
                    echo "禁止上传此类型的文件。<br/><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ($ftip != "txt") {
                    echo "这不是 .txt 文本文件。<br/><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if (strlen($filebase64) > 0) {
                    $FileName = "temp/$tmp_name";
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
                        echo '文件已上传！<br/>';
                        $txt = file_get_contents("temp/$tmp_name");
                        if (mb_check_encoding($txt, 'windows-1251')) {
                            $txt = iconv("windows-1251", "UTF-8", $txt);

                        }
                        elseif (mb_check_encoding($txt, 'KOI8-R')) {
                            $txt = iconv("KOI8-R", "UTF-8", $txt);
                        }
                        elseif (mb_check_encoding($txt, 'UTF-8')) {
                            $txt = $txt;
                        }
                        else {
                            echo "文件编码无法识别！<br /><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        if (!empty ($_POST['anons'])) {
                            $anons = mb_substr($_POST['anons'], 0, 100);
                        }
                        else {
                            $anons = mb_substr($txt, 0, 100);
                        }
                        db_query("INSERT INTO `lib` (
								refid,
								time,
								type,
								name,
								announce,
								text,
								avtor,
								ip,
								soft,
								moder
								) VALUES(
								?,
								?,
								'bk',
								?,
								?,
								?,
								?,
								?,
								?,
								'1'
								)", array ($id, $realtime, $name, $anons, $txt, $login, $ipl, $agn));
                        unlink("temp/$tmp_name");
                        $cid = $db->lastInsertId();
                        echo "文章已添加<br/><a href='index.php?id=" . $cid . "'>查看文章</a><br/>";
                    }
                    else {
                        echo '文件上传出错<br/>';
                    }
                }
            }
        }
        else {
            echo "上传文章<br/>（支持 Win-1251、KOI8-R、UTF-8 编码）<br/><form action='index.php?act=load&amp;id=" . $id .
            "' method='post' enctype='multipart/form-data'>文章标题（最多 50 字符）<br/><input type='text' name='name'/><br/>摘要（最多 100 字符）<br/><input type='text' name='anons'/><br/>选择文本文件（.txt）：<br/><input type='file' name='fail'/><hr/>Opera Mini 专用：<br/><input name='fail1' value =''/>&nbsp;<br/>
<a href='op:fileselect'>选择文件</a>
<hr/><input type='submit' name='submit' value='确定'/><br/></form><a href ='index.php?id="
            . $id . "'>返回</a><br/>";
        }
    }
    else {
        echo "该分类用于存放子分类，不能添加文章<br/>";
    }
}
else {
    header("location: index.php");
}

?>