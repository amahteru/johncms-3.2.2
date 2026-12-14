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

define('_IN_JOHNCMS', 1);

$headmod = 'load';
$textl = '下载区';
require_once ("../incfiles/core.php");
require_once ("../incfiles/mp3.php");
$filesroot = "../download";
$screenroot = "$filesroot/screen";
$loadroot = "$filesroot/files";

$error = '';
if (!$set['mod_down'] && $rights < 7)
    $error = '下载区已关闭';
elseif ($set['mod_down'] == 1 && !$user_id)
    $error = '下载区仅对<a href="../login.php">已登录</a>用户开放';
if ($error) {
    require_once ("../incfiles/head.php");
    echo '<div class="rmenu"><p>' . $error . '</p></div>';
    require_once ("../incfiles/end.php");
    exit;
}

$do
    = array('rat', 'delmes', 'search', 'addkomm', 'komm', 'new', 'zip', 'arc', 'down', 'dfile', 'opis', 'renf', 'screen', 'ren', 'import', 'cut', 'refresh', 'upl', 'view', 'makdir', 'select', 'preview', 'delcat', 'mp3');
if (in_array($act, $do
        ) ) {
        require_once ($act . '.php');
}
else {
    require_once ("../incfiles/head.php");
    if (!$set['mod_down'])
        echo '<p><font color="#FF0000"><b>下载区已关闭！</b></font></p>';
    $old = $realtime - (3 * 24 * 3600);
    echo '<p><a href="?act=new">最新文件</a> (' . db_query("SELECT COUNT(*) FROM `download` WHERE `time` > ? AND `type` = 'file'", array ($old))->fetchColumn() . ')</p>';
    if (empty ($_GET['cat'])) {
        $cat = 0;
        echo '<div class="phdr">下载区</div>';
    }
    else {
        $cat = intval($_GET['cat']);
        $req = db_query("SELECT * FROM `download` WHERE `type` = 'cat' AND `id` = ? LIMIT 1", array ($cat));
        $res = $req->fetch();
        if ($req->rowCount() == 0 || !is_dir($res['adres'] . '/' . $res['name'])) {
            echo '<p>错误！<br />文件夹不存在<br /><a href="index.php">返回</a></p>';
            require_once ('../incfiles/end.php');
            exit;
        }
        $tree = array();
        $dirid = $cat;
        while ($dirid != '0' && $dirid != "") {
            $req = db_query("SELECT * FROM `download` WHERE `type` = 'cat' and `id` = ? LIMIT 1", array ($dirid));
            $res = $req->fetch();
            $tree[] = '<a href="index.php?cat=' . $dirid . '">' . $res['text'] . '</a>';
            $dirid = $res['refid'];
        }
        krsort($tree);
        $cdir = array_pop($tree);
        echo '<div class="phdr"><a href="index.php">下载区</a> | ';
        foreach ($tree as $value) {
            echo $value . ' | ';
        }
        echo '<b>' . strip_tags($cdir) . '</b></div>';
    }
    $req = db_query("SELECT COUNT(*) FROM `download` WHERE `refid` = ? AND `type` = 'cat'", array ($cat));
    $totalcat = $req->fetchColumn();
    $req = db_query("SELECT COUNT(*) FROM `download` WHERE `refid` = ? AND `type` = 'file'", array ($cat));
    $totalfile = $req->fetchColumn();
    $total = $totalcat + $totalfile;
    if ($total > 0) {
        $zap = db_query("SELECT * FROM `download` WHERE `refid` = ? ORDER BY `type` ASC, CASE WHEN `type` = 'cat' THEN `text` END ASC, `name` ASC LIMIT " . $start . "," . $kmess, array ($cat));
        $i = 0;
        while ($zap2 = $zap->fetch()) {
            if ($totalcat > 0 && $zap2['type'] == 'cat') {
                echo '<div class="list1">';
                echo '<a href="?cat=' . $zap2['id'] . '">' . $zap2['text'] . '</a>';
                $g1 = 0;
                $req = db_query("SELECT COUNT(*) FROM `download` WHERE `type` = 'file' AND `adres` LIKE ?", array ($zap2['adres'] . '/' . $zap2['name'] . '%'));
                $g = $req->fetchColumn();
                $old = $realtime - (3 * 24 * 3600);
                $req = db_query("SELECT COUNT(*) FROM `download` WHERE `type` = 'file' AND `adres` LIKE ? AND `time` > ?", array ($zap2['adres'] . '/' . $zap2['name'] . '%', $old));
                $g1 = $req->fetchColumn();
                echo "($g";
                if ($g1 != 0) {
                    echo "/+$g1)</div>";
                }
                else {
                    echo ")</div>";
                }
            }
            if ($totalfile > 0 && $zap2['type'] == 'file') {
                echo '<div class="list2">';
                $ft = format($zap2['name']);
                switch ($ft) {
                    case "mp3" :
                        $imt = "mp3.png";
                        break;
                    case "zip" :
                        $imt = "rar.png";
                        break;
                    case "jar" :
                        $imt = "jar.png";
                        break;
                    case "gif" :
                        $imt = "gif.png";
                        break;
                    case "jpg" :
                        $imt = "jpg.png";
                        break;
                    case "png" :
                        $imt = "png.png";
                        break;
                    default :
                        $imt = "file.gif";
                        break;
                }
                echo '<img src="' . $filesroot . '/img/' . $imt . '" alt=""/><a href="?act=view&amp;file=' . $zap2['id'] . '">' . htmlentities($zap2['name'], ENT_QUOTES, 'UTF-8') . '</a>';
                if ($zap2['text'] != "") {
                    $tx = $zap2['text'];
                    if (mb_strlen(html_entity_decode(strip_tags($tx), ENT_QUOTES, 'UTF-8')) > 100) {
                        $tx = htmlentities(mb_substr(html_entity_decode(str_replace('<br />', ' ', $tx), ENT_QUOTES, 'UTF-8'), 0, 90), ENT_QUOTES, 'UTF-8');
                        $tx .= '...';
                    }
                    echo '<div class="sub">' . $tx . '</div>';
                }
                echo '</div>';
            }
            ++$i;
        }
    }
    else {
        echo '<div class="menu"><p>此分类下暂无文件</p></div>';
    }
    echo '<div class="phdr">';
    if ($totalcat > 0)
        echo '文件夹：' . $totalcat;
    echo '&nbsp;&nbsp;&nbsp;';
    if ($totalfile > 0)
        echo '文件：' . $totalfile;
    echo '</div>';
    if ($total > $kmess) {
        echo '<p>' . pagenav('index.php?cat=' . $cat . '&amp;', $start, $total, $kmess) . '</p>';
        echo '<p><form action="index.php" method="get"><input type="hidden" name="cat" value="' . $cat . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
    }
    if ($rights == 4 || $rights >= 6) {
        echo '<p><div class="func">';
        echo '<a href="?act=makdir&amp;cat=' . $cat . '">新建文件夹</a><br/>';
        if (!empty ($_GET['cat'])) {
            $delcat = db_query("select * from `download` where type = 'cat' and refid = ?", array ($cat));
            $delcat1 = $delcat->rowCount();
            if ($delcat1 == 0) {
                echo "<a href='?act=delcat&amp;cat=" . $cat . "&amp;token=" . csrf_token() . "'>删除文件夹</a><br/>";
            }
            echo "<a href='?act=ren&amp;cat=" . $cat . "'>重命名文件夹</a><br/>";
            echo "<a href='?act=select&amp;cat=" . $cat . "'>上传文件</a><br/>";
            echo "<a href='?act=import&amp;cat=" . $cat . "'>导入文件</a><br/>";
        }
        echo '<a href="?act=refresh&amp;token=' . csrf_token() . '">刷新</a>';
        echo '</div></p>';
    }
    if (!empty ($cat))
        echo '<p><a href="index.php">返回下载区</a></p>';
    echo "<a href='?act=preview'>图片预览尺寸</a><br/>";
    if (empty ($cat)) {
        echo "<form action='?act=search' method='post'>";
        echo "搜索文件：<br/><input type='text' name='srh' size='20' maxlength='20' title='请输入关键词' value=''/><br/>";

        echo "<input type='submit' title='点击搜索' value='搜索'/></form><br/>";
    }
}

require_once ('../incfiles/end.php');

?>