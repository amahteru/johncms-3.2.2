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
$im = array();
$delimag = opendir("$filesroot/graftemp");
while ($imd = readdir($delimag)) {
    if ($imd != "." && $imd != ".." && $imd != "index.php") {
        $im[] = $imd;
    }
}
closedir($delimag);
$totalim = count($im);
for ($imi = 0; $imi < $totalim; $imi++) {
    $filtime[$imi] = filemtime("$filesroot/graftemp/$im[$imi]");
    $tim = time();
    $ftime1 = $tim - 10;
    if ($filtime[$imi] < $ftime1) {
        unlink("$filesroot/graftemp/$im[$imi]");
    }
}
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
$_SESSION['downl'] = rand(1000, 9999);
$siz = filesize("$adrfile[adres]/$adrfile[name]");
$siz = round($siz / 1024, 2);
$filtime = filemtime("$adrfile[adres]/$adrfile[name]");
$filtime = date("Y-m-d", $filtime);
echo "文件：" . htmlentities($adrfile['name'], ENT_QUOTES, 'UTF-8') . "<br/>大小：$siz KB<br/>上传日期：$filtime<br/>";
$graf = array("gif", "jpg", "png");
$prg = strtolower(format($adrfile['name']));
if (in_array($prg, $graf)) {
    $namefile = $adrfile['name'];
    $infile = "$adrfile[adres]/$namefile";
    $sizs = @GetImageSize($infile);
    if ($sizs && $sizs[0] > 0 && $sizs[1] > 0) {
        $width = $sizs[0];
        $height = $sizs[1];
        echo "尺寸：$width*$height px<br/>";
        $razm = !empty ($_SESSION['razm']) ? $_SESSION['razm'] : 50;
        $quality = 100;
        $x_ratio = $razm / $width;
        $y_ratio = $razm / $height;
        if (($width <= $razm) && ($height <= $razm)) {
            $tn_width = $width;
            $tn_height = $height;
        }
        else
            if (($x_ratio * $height) < $razm) {
                $tn_height = ceil($x_ratio * $height);
                $tn_width = $razm;
            }
            else {
                $tn_width = ceil($y_ratio * $width);
                $tn_height = $razm;
        }
        $im = false;
        switch ($prg) {
            case "gif" :
                $im = @ImageCreateFromGIF($infile);
                break;
            case "jpg" :
            case "jpeg" :
                $im = @ImageCreateFromJPEG($infile);
                break;
            case "png" :
                $im = @ImageCreateFromPNG($infile);
                break;
        }
        if ($im) {
            $im1 = ImageCreateTrueColor($tn_width, $tn_height);
            imagecopyresized($im1, $im, 0, 0, 0, 0, $tn_width, $tn_height, $width, $height);
            $path = "$filesroot/graftemp";
            switch ($prg) {
                case "gif" :
                    $imagnam = "$path/$namefile.temp.gif";
                    ImageGif($im1, $imagnam);
                    echo "<img src='$path/" . rawurlencode(basename($imagnam)) . "' alt=''/><br/>";
                    break;
                case "jpg" :
                case "jpeg" :
                    $imagnam = "$path/$namefile.temp.jpg";
                    imageJpeg($im1, $imagnam, $quality);
                    echo "<img src='$path/" . rawurlencode(basename($imagnam)) . "' alt=''/><br/>";
                    break;
                case "png" :
                    $imagnam = "$path/$namefile.temp.png";
                    imagePng($im1, $imagnam);
                    echo "<img src='$path/" . rawurlencode(basename($imagnam)) . "' alt=''/><br/>";
                    break;
            }
            @ chmod("$imagnam", 0644);
        }
    }
}
if ($prg == "mp3") {
    $id3 = new MP3_Id();
    $result = $id3->read("$adrfile[adres]/$adrfile[name]");
    $result = $id3->study();

    echo '<p>';
    echo '艺术家：<b>' . htmlspecialchars(to_utf8($id3->artists), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</b><br />';
    echo '专辑：<b>' . htmlspecialchars(to_utf8($id3->album), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</b><br />';
    echo '发行年份：<b>' . htmlspecialchars(to_utf8($id3->year), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</b><br />';
    echo '曲目：<b>' . htmlspecialchars(to_utf8($id3->name), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</b>';
    echo '</p>';

    echo "声道：" . $id3->getTag('mode') . "<br/>";
    if ($id3->getTag('bitrate') != 0) {
        echo "比特率：" . $id3->getTag('bitrate') . " kbps<br/>
时长：" . $id3->getTag('length') . "<br/>";
    }
    else {
        echo "无法识别编码格式<br/>";
    }
}
if (empty ($adrfile['text'])) {
    echo "<p>暂无描述</p>";
}
else {
    echo "<p>描述：<br/>$adrfile[text]</p>";
}

if (!empty ($adrfile['ip'])) {
    echo "下载次数：$adrfile[ip]<br/>";
}

if (!empty ($adrfile['soft'])) {
    $rating = explode(",", $adrfile['soft']);

    $rat = $rating[0] / $rating[1];
    $rat = round($rat, 2);
    echo "平均评分：$rat<br/>评价人数：$rating[1] 人<br/>";
}

echo "评分：<br/><form action='index.php?act=rat&amp;id=" . $file . "' method='post'><input type='hidden' name='token' value='" . csrf_token() . "'/><select name='rat'>";
for ($i = 10; $i >= 1;--$i) {
    echo "<option>$i</option>";
}
echo "</select><input type='submit' value='确定'/></form><br/>";
if ((!in_array($prg, $graf)) && ($prg != "mp3")) {
    if (empty ($adrfile['screen'])) {
        echo "暂无截图<br/>";
    }
    else {
        echo "截图<br/>";
        $infile = "$screenroot/$adrfile[screen]";
        $sizs = is_file($infile) ? @GetImageSize($infile) : false;
        if ($sizs && $sizs[0] > 0 && $sizs[1] > 0) {
            $razm = !empty ($_SESSION['razm']) ? $_SESSION['razm'] : 50;
            $width = $sizs[0];
            $height = $sizs[1];
            $quality = 100;
            $angle = 0;
            $fontsiz = 20;
            $tekst = preg_match('/^[\x20-\x7E]+$/', $copyright) ? $copyright : parse_url($home, PHP_URL_HOST);
            $x_ratio = $razm / $width;
            $y_ratio = $razm / $height;
            if (($width <= $razm) && ($height <= $razm)) {
                $tn_width = $width;
                $tn_height = $height;
            }
            else
                if (($x_ratio * $height) < $razm) {
                    $tn_height = ceil($x_ratio * $height);
                    $tn_width = $razm;
                }
                else {
                    $tn_width = ceil($y_ratio * $width);
                    $tn_height = $razm;
            }
            $format = format($infile);
            $im = false;
            switch ($format) {
                case "gif" :
                    $im = @ImageCreateFromGIF($infile);
                    break;
                case "jpg" :
                case "jpeg" :
                    $im = @ImageCreateFromJPEG($infile);
                    break;
                case "png" :
                    $im = @ImageCreateFromPNG($infile);
                    break;
            }
            if ($im) {
                $color = imagecolorallocate($im, 55, 255, 255);
                $arr = array();
                $fontdir = opendir("$filesroot/fonts");
                while ($ttf = readdir($fontdir)) {
                    if ($ttf != "." && $ttf != ".." && $ttf != "index.php") {
                        $arr[] = $ttf;
                    }
                }

                $it = count($arr);
                $ii = rand(0, $it - 1);
                $fontus = "$filesroot/fonts/$arr[$ii]";
                $font_size = ceil(($width + $height) / 15);
                imagettftext($im, $font_size, $angle, '10', $height - 10, $color, $fontus, $tekst);

                $im1 = imagecreatetruecolor($tn_width, $tn_height);
                $namefile = "$adrfile[name]";

                imagecopyresized($im1, $im, 0, 0, 0, 0, $tn_width, $tn_height, $width, $height);
                $path = "$filesroot/graftemp";
                switch ($format) {
                    case "gif" :
                        $imagnam = "$path/$namefile.temp.gif";
                        ImageGif($im1, $imagnam);
                        echo "<img src='$path/" . rawurlencode(basename($imagnam)) . "' alt=''/><br/>";
                        break;
                    case "jpg" :
                    case "jpeg" :
                        $imagnam = "$path/$namefile.temp.jpg";
                        imageJpeg($im1, $imagnam, $quality);
                        echo "<img src='$path/" . rawurlencode(basename($imagnam)) . "' alt=''/><br/>";
                        break;
                    case "png" :
                        $imagnam = "$path/$namefile.temp.png";
                        imagePng($im1, $imagnam);
                        echo "<img src='$path/" . rawurlencode(basename($imagnam)) . "' alt=''/><br/>";
                        break;
                }
            }
        }
    }
}
if (($rights == 4 || $rights >= 6) && (!empty ($_GET['file']))) {
    echo "<hr/>";
    if ((!in_array($prg, $graf)) && ($prg != "mp3")) {
        echo "<a href='?act=screen&amp;file=" . $file . "'>截图</a><br/>";
    }
    echo "<a href='?act=opis&amp;file=" . $file . "'>描述</a><br/>";
    echo "<a href='?act=renf&amp;file=" . $file . "'>重命名文件</a><br/>";
    echo "<a href='?act=dfile&amp;file=" . $file . "&amp;token=" . csrf_token() . "'>删除文件</a><hr/>";
}
if ($prg == "mp3") {
    echo "<a href='?act=cut&amp;id=" . $file . "'>剪辑</a><br/>";
}
if ($prg == "zip") {
    echo "<a href='?act=zip&amp;file=" . $file . "'>打开压缩包</a><br/>";
}
echo "<a href='?act=down&amp;id=" . $file . "'>下载</a><br/>";
if ($set['mod_down_comm'] || $rights >= 7) {
    $totalkomm = db_query("SELECT COUNT(*) FROM `download` WHERE `type` = 'komm' AND `refid` = ?", array ($file))->fetchColumn();
    echo "<a href='?act=komm&amp;id=" . $file . "'>评论 ($totalkomm)</a><br/>";
}
$dnam = db_query("select * from `download` where type = 'cat' and id = ?", array ($adrfile['refid']));
$dnam1 = $dnam->fetch();
$dirname = $dnam1 ? $dnam1['text'] : '';
$nadir = $adrfile['refid'];
while ($nadir != "" && $nadir != "0") {
    echo "&#187;<a href='?cat=" . $nadir . "'>$dirname</a><br/>";
    $dnamm = db_query("select * from `download` where type = 'cat' and id = ?", array ($nadir));
    $dnamm1 = $dnamm->fetch();
    $dnamm2 = db_query("select * from `download` where type = 'cat' and id = ?", array ($dnamm1['refid']));
    $dnamm3 = $dnamm2->fetch();
    $nadir = $dnamm1['refid'];
    $dirname = $dnamm3['text'] ?? null;
}
echo "&#187;<a href='?'>返回下载区</a><br/>";

?>