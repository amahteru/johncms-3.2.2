<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if (!class_exists('MP3_Id')) {
    require_once ("../incfiles/mp3.php");
}
require_once ("../incfiles/head.php");
$mp = array();
$delmp3 = opendir("$filesroot/mp3temp");
while ($muzd = readdir($delmp3)) {
    if ($muzd != "." && $muzd != ".." && $muzd != "index.php") {
        $mp[] = $muzd;
    }
}
closedir($delmp3);
$totalmp = count($mp);
for ($imp = 0; $imp < $totalmp; $imp++) {
    $filtime[$imp] = filemtime("$filesroot/mp3temp/$mp[$imp]");
    $tim = time();
    $ftime1 = $tim - 300;
    if ($filtime[$imp] < $ftime1) {
        unlink("$filesroot/mp3temp/$mp[$imp]");
    }
}
$rand = rand(1, 999);
$fid = !empty ($_POST['fid']) ? intval($_POST['fid']) : 0;
$mp3 = '';
$muz1 = false;
if (!empty ($_GET['id'])) {
    $id = intval($_GET['id']);
    $muz = db_query("select * from `download` where type = 'file' and id = ?", array ($id));
    $muz1 = $muz->fetch();
    if ($muz1) {
        $mp3 = "$muz1[adres]/$muz1[name]";
        $mp3 = str_replace("../", "", $mp3);
        $mp3 = rtrim($home, '/') . '/' . ltrim($mp3, '/');
    }
}
if (!isset ($_POST['a']) || empty ($_POST['a'])) {
    $_SESSION['rand'] = $rand;
    print "<form action='?act=cut' method='post'>";
    $id3 = new MP3_Id();
    if ($muz1) {
        $result = $id3->read("$muz1[adres]/$muz1[name]");
        $result = $id3->study();
    }
    if (!empty ($mp3)) {
        echo "剪辑文件 $muz1[name]<br/><input type='hidden' name='url' value='" . $mp3 . "'/>";
    }
    else {
        echo "MP3 链接：<br/><input type='text' title='请输入 URL' name='url' value='http://'/><br/>";
        echo "<input type='submit' name='a' value='信息'/><br/>";
    }
    if (!empty ($mp3) && $id3->getTag('bitrate') == "0") {
        echo "无法识别编码格式<br/>仅支持按大小剪辑<br/>";
    }
    echo "<input type='hidden' name='fid' value='" . $id . "'/>剪辑方式：<br/>
<select title='选择方式' name='way'>
<option value='size'>按大小</option>";
    if ($id3->getTag('bitrate') != 0) {
        echo "<option value='time'>按时间</option>";
    }
    echo "</select><br/>
起始位置（KB 或秒）：<br/>
<input type='text' title='片段起点' name='s'/><br/>
<input type='hidden' name='rnd' value='" . $rand .
    "'/>
结束位置（KB 或秒）：<br/>
<input type='text' title='片段终点' name='p'/><br/>
<input type='submit' name='a' value='剪辑'/>
</form>";

    if (!empty ($id)) {
        echo "<a href='?act=view&amp;file=" . $id . "'>返回文件</a><br/>";
    }
}
else {
    $url = trim($_POST['url'] ?? '');
    $a = check(trim($_POST['a'] ?? ''));
    $s = intval(trim($_POST['s'] ?? ''));
    $p = intval(trim($_POST['p'] ?? ''));
    $way = check(trim($_POST['way'] ?? ''));
    $error = 0;
    $local_file = false;
    $home_parts = parse_url($home);
    $url_parts = parse_url($url);
    if (is_array($home_parts) && is_array($url_parts)) {
        $url_scheme = strtolower($url_parts['scheme'] ?? '');
        $home_scheme = strtolower($home_parts['scheme'] ?? '');
        $url_port = $url_parts['port'] ?? ($url_scheme === 'https' ? 443 : 80);
        $home_port = $home_parts['port'] ?? ($home_scheme === 'https' ? 443 : 80);
        $home_path = rtrim($home_parts['path'] ?? '', '/');
        $url_path = rawurldecode($url_parts['path'] ?? '');
        $down_prefix = $home_path . '/download/files/';
        if (preg_match('/^https?:\/\/([a-z0-9-]+(\.[a-z0-9-]+)*|([0-9]{1,3}\.){3}[0-9]{1,3})(:[0-9]{1,5})?\/[^\r\n?#]+\.mp3$/i', $url)
            && $url_scheme === $home_scheme
            && strtolower($url_parts['host'] ?? '') === strtolower($home_parts['host'] ?? '')
            && $url_port === $home_port
            && empty($url_parts['query'])
            && empty($url_parts['fragment'])
            && strpos($url_path, "\0") === false
            && strpos($url_path, $down_prefix) === 0
        ) {
            $rel_path = substr($url_path, strlen($down_prefix));
            $base_dir = realpath($loadroot);
            $candidate = ($base_dir !== false && $rel_path !== '') ? realpath($base_dir . DIRECTORY_SEPARATOR . $rel_path) : false;
            if ($candidate !== false
                && strpos($candidate, $base_dir . DIRECTORY_SEPARATOR) === 0
                && is_file($candidate)
                && preg_match('/\.mp3$/i', $candidate)
            ) {
                $local_file = $candidate;
            }
        }
    }
    if ($local_file === false) {
        print "这不是 MP3 文件！<br/>";
        $error = 1;
    }
    if ($a != "信息") {
        if (!isset ($s) || empty ($s)) {
            print "您尚未输入起始数值！<br/> ";
            $error = 2;
        }
        if (!isset ($p) || empty ($p)) {
            print "您尚未输入结束数值！<br/> ";
            $error = 2;
        }
        if ($error == 2) {
            echo "<a href='?act=cut&amp;id=" . $fid . "'>修改！</a><br/>";
        }
    }
    if ($error == 0) {
        $randint = rand(10000000, 99999999);
        $randintval = "$randint.mp3";
        $randintval = "$filesroot/mp3temp/$randintval";
        if (copy($local_file, $randintval)) {
            if ($a == "信息") {
                if (!empty ($_POST['fid'])) {
                    $fid = intval($_POST['fid']);
                }
                $id3 = new MP3_Id();
                $result = $id3->read($randintval);
                $result = $id3->study();
                print $id3->getTag('mode') . "<br/>
<u>大小：</u> " . round($id3->getTag('filesize') / 1024) . " KB<br/>
<u>比特率：</u> " . $id3->getTag('bitrate') . " kbps<br/>
<u>时长：</u> "
                . $id3->getTag('length') . "<br/>
<u>采样率：</u> " . $id3->getTag('frequency') . " Hz<br/>
<a href='?act=cut&amp;id=" . $fid . "'>返回</a><br/>";
            }
            else {
                $fp = fopen($randintval, "rb");
                $raz = filesize($randintval);
                if ($way == "size") {
                    $s = $s * 1024;
                    $p = $p * 1024;
                    if ($s > $raz || $s < 0) {
                        $s = 0;
                    }
                    if ($p > $raz || $p < $s) {
                        $p = $raz;
                    }
                }
                else {
                    $id3 = new MP3_Id();
                    $result = $id3->read($randintval);
                    $result = $id3->study();
                    $byterate = $id3->getTag('bitrate') / 8;
                    if ($byterate > 0) {
                        $secbit = $raz / 1024 / $byterate;
                        if ($s > $secbit || $s < 0) {
                            $s = 0;
                        }
                        if ($p > $secbit || $p < $s) {
                            $p = $secbit;
                        }
                        $s = $s * $byterate * 1024;
                        $p = $p * $byterate * 1024;
                    }
                    else {
                        $s = 0;
                        $p = $raz;
                    }
                }
                $s = intval($s);
                $p = intval($p - $s);
                fseek($fp, $s);
                $filefp = $p > 0 ? fread($fp, $p) : '';
                fclose($fp);
                unlink($randintval);
                if (!empty ($_SESSION['rand'])) {
                    $fp = fopen($randintval, "xb");
                    if ($fp) {
                        if (fwrite($fp, $filefp) !== false) {
                            print "文件剪辑成功！<br/>链接有效期为 5 分钟<br/>
<a href='?act=mp3&amp;r=" . $randint . "'>下载</a><br/>";

                            echo "<a href='?act=cut'>再剪一个！</a><br/>";
                            unset ($_SESSION['rand']);
                        }
                        fclose($fp);
                    }
                }
                else {
                    print "错误！<br/> <a href='?act=cut'>返回</a><br/>";
                }
            }
        }
        else {
            print "无法读取文件！ <a href='?act=cut'>返回</a><br/>";
        }
    }
}
echo "<a href='?'>返回下载区</a><br/>";

?>