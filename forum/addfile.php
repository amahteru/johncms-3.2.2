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

require_once ("../incfiles/head.php");
if (!$id || !$user_id || !empty($ban['1']) || !empty($ban['11'])) {
    echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
$req = db_query("SELECT * FROM `forum` WHERE `id`= ? LIMIT 1", array ($id));
$res = $req->fetch();
if (!$res || $res['from'] != $login) {
    echo '<p>错误！</p>';
    require_once ("../incfiles/end.php");
    exit;
}
$req1 = db_query("SELECT COUNT(*) FROM `cms_forum_files` WHERE `post` = ?", array ($id));
if ($req1->fetchColumn() > 0) {
    echo '<p>错误！<br />文件已上传</p>';
    require_once ("../incfiles/end.php");
    exit;
}
switch ($res['type']) {
    case "m" :
        if (isset ($_POST['submit'])) {
            $do_file = false;
            $do_file_mini = false;
            if (($_FILES['fail']['size'] ?? 0) > 0) {
                $do_file = true;
                $fname = strtolower($_FILES['fail']['name']);
                $fsize = $_FILES['fail']['size'];
            }
            elseif (strlen($_POST['fail1'] ?? '') > 0) {
                $do_file_mini = true;
                $array = explode('file=', $_POST['fail1']);
                $fname = strtolower($array [0]);
                $filebase64 = $array [1] ?? '';
                $fsize = strlen(base64_decode($filebase64));
            }
            if ($do_file || $do_file_mini) {
                $al_ext = array_merge($ext_win, $ext_java, $ext_sis, $ext_doc, $ext_pic, $ext_zip, $ext_video, $ext_audio, $ext_other);
                $ext = explode(".", $fname);
                if ($fsize > 1024 * $flsz) {
                    echo '<p><b>错误！</b></p><p>文件大小超过 ' . $flsz . ' KB。';
                    echo '</p><p><a href="index.php?act=addfile&amp;id=' . $id . '">重试</a></p>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if (count($ext) != 2) {
                    echo '<p><b>错误！</b></p><p>文件名不正确！<br />';
                    echo '仅允许上传包含文件名和单个扩展名的文件（<b>name.ext</b>）。<br />';
                    echo '禁止上传没有文件名、没有扩展名或包含双重扩展名的文件。';
                    echo '</p><p><a href="index.php?act=addfile&amp;id=' . $id . '">重试</a></p>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if (!in_array($ext[1], $al_ext)) {
                    echo '<p><b>错误！</b></p><p>不允许的文件类型！<br />';
                    echo '仅允许上传以下扩展名的文件：<br />';
                    echo implode(', ', $al_ext);
                    echo '</p><p><a href="index.php?act=addfile&amp;id=' . $id . '">重试</a></p>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if (mb_strlen($fname) > 30) {
                    echo '<p><b>错误！</b></p><p>文件名长度不得超过 30 个字符！';
                    echo '</p><p><a href="index.php?act=addfile&amp;id=' . $id . '">重试</a></p>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if (!file_name_ok($fname)) {
                    echo '<p><b>错误！</b></p><p>文件名包含不允许的字符。<br />';
                    echo '仅允许使用中英文字母、数字、空格及部分符号（ .()+_- ）<br />禁止包含空格。';
                    echo '</p><p><a href="index.php?act=addfile&amp;id=' . $id . '">重试</a></p>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if (file_exists("files/$fname")) {
                    $fname = $realtime . $fname;
                }
                if ($do_file) {
                    if ((move_uploaded_file($_FILES["fail"]["tmp_name"], "files/$fname")) == true) {
                        @ chmod("files/$fname", 0777);
                        echo '附件已添加！<br/>';
                    }
                    else {
                        echo '添加附件出错。<br/><a href="index.php?act=addfile&amp;id=' . $id . '">重试</a><br/>';
                        require_once ('../incfiles/end.php');
                        exit;
                    }
                }
                elseif ($do_file_mini) {
                    if (strlen($filebase64) > 0) {
                        $FileName = "files/$fname";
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
                            echo '附件已添加。<br/>';
                        }
                        else {
                            echo '添加附件出错。<br/><a href="index.php?act=addfile&amp;id=' . $id . '">重试</a><br/>';
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                    }
                }
                $ext = strtolower($ext[1]);
                if (in_array($ext, $ext_win))
                    $type = 1;
                elseif (in_array($ext, $ext_java))
                    $type = 2;
                elseif (in_array($ext, $ext_sis))
                    $type = 3;
                elseif (in_array($ext, $ext_doc))
                    $type = 4;
                elseif (in_array($ext, $ext_pic))
                    $type = 5;
                elseif (in_array($ext, $ext_zip))
                    $type = 6;
                elseif (in_array($ext, $ext_video))
                    $type = 7;
                elseif (in_array($ext, $ext_audio))
                    $type = 8;
                else
                    $type = 9;
                $req2 = db_query("SELECT * FROM `forum` WHERE `id` = ? LIMIT 1", array ($res['refid']));
                $res2 = $req2->fetch();
                $req3 = db_query("SELECT * FROM `forum` WHERE `id` = ? LIMIT 1", array ($res2['refid']));
                $res3 = $req3->fetch();
                db_query("INSERT INTO `cms_forum_files` SET
				`cat` = ?,
				`subcat` = ?,
				`topic` = ?,
				`post` = ?,
				`time` = ?,
				`filename` = ?,
				`filetype` = ?", array ($res3['refid'], $res2['refid'], $res['refid'], $id, $res['time'], $fname, $type));
            }
            else {
                echo '文件传输错误<br />';
            }
            $pa = db_query("SELECT `id` FROM `forum` WHERE `type` = 'm' AND `refid` = ?", array ($res['refid']));
            $pa2 = $pa->rowCount();
            $page = ceil($pa2 / $kmess);
            echo "<br/><a href='index.php?id=" . $res['refid'] . "&amp;page=" . $page . "'>继续</a><br/>";
        }
        else {
            echo '<div class="phdr"><b>添加附件</b></div>';
            echo '<div class="gmenu"><form action="index.php?act=addfile&amp;id=' . $id . '" method="post" enctype="multipart/form-data"><p>';
            if (stripos($agn, 'Opera/8.01') === false) {
                echo '<input type="file" name="fail"/>';
            }
            else {
                echo '<input name="fail1" value =""/>&nbsp;<br/><a href="op:fileselect">选择文件</a>';
            }
            echo '</p><p><input type="submit" name="submit" value="发送"/></p></form></div>';
            echo '<div class="phdr">最大大小：' . $flsz . ' KB</div>';
        }
        break;

    default :
        echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
        break;
}

?>