<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
$cat = 0;
if ($rights == 4 || $rights >= 6) {
    if (empty ($_GET['cat'])) {
        $cat = 0;
        $loaddir = $loadroot;
    }
    else {
        $cat = intval(trim($_GET['cat']));
        provcat($cat);
        $cat1 = db_query("select * from `download` where type = 'cat' and id = ?", array ($cat));
        $adrdir = $cat1->fetch();
        $loaddir = "$adrdir[adres]/$adrdir[name]";
    }
    if (isset ($_POST['submit'])) {
        $url = trim($_POST['url']);
        $opis = check(trim($_POST['opis']));
        $newn = check(trim($_POST['newn']));
        $tipf = format($url);
        if (preg_match('/[^a-z0-9.()+_-]/i', $newn)) {
            echo
            "新文件名 <b>$newn</b> 中包含非法字符<br/>仅允许使用英文字母、数字及部分符号（ .()+_- ）<br /><a href='?act=import&amp;cat="
            . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        if (!preg_match('#^https?://[^/]#i', $url) || !preg_match('/^[a-z0-9]+$/i', $tipf) || preg_match('/php|^pl$|^cgi$|^phtml$/i', $tipf)) {
            echo "只能通过 http/https 导入，且不允许导入此类型的文件<br/><a href='?act=import&amp;cat=" . $cat . "'>重试</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        $import = "$loaddir/$newn.$tipf";
        if (!file_exists($import)) {
            if (copy($url, $import)) {
                $ch = "$newn.$tipf";
                echo "文件上传成功<br/>";
                db_query("insert into `download` values(0,?,?,?,?,'file','','0','',?,'')", array ($cat, $loaddir, $realtime, $ch, $opis));
            }
            else {
                echo "文件上传失败！<br/>";
            }
        }
        else {
            echo "错误：该目录中已存在同名文件<br/>";
        }
    }
    else {
        echo "通过 HTTP 远程导入<br/>";
        echo "<form action='?act=import&amp;cat=" . $cat . "' method='post'>";
        echo
        "请输入 URL：<br/><input type='text' name='url' value='http://'/> <br/>描述：<br/><textarea name='opis'></textarea><br/>另存为（不含扩展名）：<br/><input type='text' name='newn'/><br/>";
        echo "<input type='submit' name='submit' value='上传'/></form><br/>";
    }
}
else {
    echo "无权访问！";
}
echo "&#187;<a href='?cat=" . $cat . "'>返回文件夹</a><br/>";

?>