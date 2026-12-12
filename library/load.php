<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                                                                    //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@johncms.com                     //
// Олег Касьянов aka AlkatraZ          alkatraz@johncms.com                   //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNCMS') or die('禁止直接访问');

if ($rights == 5 || $rights >= 6) {
    if (empty ($_GET['id'])) {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval(trim($_GET['id']));
    $typ = db_query("select * from `lib` where id=?", array ($id));
    $ms = $typ->fetch();
    if ($id != 0 && ($ms['type'] ?? null) != "cat") {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if (($ms['ip'] ?? 0) == 0) {
        if (isset ($_POST['submit'])) {
            if (empty ($_POST['name'])) {
                echo "您未输入标题！<br/><a href='index.php?act=load&amp;id=" . $id . "'>重试</a><br/>";
                require_once ('../incfiles/end.php');
                exit;
            }
            $name = mb_substr($_POST['name'], 0, 50);
            $fname = $_FILES['fail']['name'] ?? '';
            $ftip = format($fname);
            $ftip = strtolower($ftip);
            if ($fname != "") {
                if (!file_name_ok($fname)) {
                    echo
                    "文件名 <b>" . check($fname) . "</b> 中包含不允许的字符<br/>仅允许使用中英文字母、数字、空格及部分符号 ( .()+_- )<br /><a href='index.php?act=load&amp;id="
                    . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ((preg_match("/\.php/i", $fname)) or (preg_match("/\.pl/i", $fname)) or ($fname == ".htaccess")) {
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
                    @ chmod("temp/$ch", 0777);
                    $txt = to_utf8(file_get_contents("temp/$ch"));
                    if ($txt === false) {
                        unlink("temp/$ch");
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
							`moder`='1'", array ($id, $realtime, $name, $anons, $login, $txt, $ipp, $agn));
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
                if (!file_name_ok($tmp_name)) {
                    echo
                    "文件名 <b>" . check($tmp_name) . "</b> 中包含不允许的字符<br/>仅允许使用中英文字母、数字、空格及部分符号 ( .()+_- )<br /><a href='index.php?act=load&amp;id="
                    . $id . "'>重试</a><br/>";
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if ((preg_match("/\.php/i", $tmp_name)) or (preg_match("/\.pl/i", $tmp_name)) or ($tmp_name == ".htaccess")) {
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
                        $txt = to_utf8(file_get_contents("temp/$tmp_name"));
                        if ($txt === false) {
                            unlink("temp/$tmp_name");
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
								)", array ($id, $realtime, $name, $anons, $txt, $login, $ipp, $agn));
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
            echo "上传文章<br/>（支持 UTF-8、GBK/GB18030 及记事本 Unicode 编码）<br/><form action='index.php?act=load&amp;id=" . $id .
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