<?php

define('_IN_JOHNCMS', 1);
session_start();
if (file_exists('../incfiles/db.php') && empty($_SESSION['install']))
    die('系统已安装。如需重新安装，请删除文件 incfiles/db.php');

echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">' . "\n";
echo '<html xmlns="http://www.w3.org/1999/xhtml">' . "\n";
echo "<title>JohnCMS 3.2.2 - 安装</title>
<style type='text/css'>
body {font-family: Arial, Helvetica, sans-serif; font-size: small; color: #000000; background-color: #FFFFFF}
h2{ margin: 0; padding: 0; padding-bottom: 4px; }
ul{ margin:0; padding-left:20px; }
li { padding-bottom: 6px; }
.red { color: #FF0000; font-weight: bold; }
.green{ color: #009933; font-weight: bold; }
.gray{ color: #999999; font: small; }
</style>
</head><body>";
echo '<h2 class="green">JohnCMS v.3.2.2</h2>系统安装<hr />';

switch ($_GET['act'] ?? '') {
    case 'set' :
        echo '<h2>系统安装</h2><ul>';
        require_once ("../incfiles/db.php");
        require_once ("../incfiles/func.php");
        $db = db_connect($db_host, $db_user, $db_pass, $db_name) or die('cannot connect to db</div></body></html>');
        $error = '';
        $query = fread(fopen('data/install.sql', 'r'), filesize('data/install.sql'));
        $pieces = split_sql($query);
        for ($i = 0; $i < count($pieces); $i++) {
            $pieces[$i] = trim($pieces[$i]);
            if (!empty ($pieces[$i]) && $pieces[$i] != "#") {
                if ($db->exec($pieces[$i]) === false) {
                    $error = $error . $db->errorInfo()[2] . '<br />';
                }
            }
        }
        if (empty ($error)) {
            echo '<span class="green">OK</span> - 数据表已创建<br />';

            $log = trim($_POST['wnickadmina']);
            $latlog = rus_lat(mb_strtolower($log));
            $par = trim($_POST['wpassadmina']);
            $par1 = password_hash($par, PASSWORD_DEFAULT);
            $meil = trim($_POST['wemailadmina']);
            $hom = trim($_POST['whome']);
            $brow = $_SERVER["HTTP_USER_AGENT"];
            $ip = $_SERVER["REMOTE_ADDR"];

            db_query("insert into `users` set
			`name`=?,
			`name_lat`=?,
			`password`=?,
			`sex`='m',
			`datereg`=?,
			`lastdate`=?,
			`mail`=?,
			`www`=?,
			`rights`='9',
			`ip`=?,
			`browser`=?,
			`preg`='1'", array ($log, $latlog, $par1, time(), time(), $meil, $hom, $ip, $brow))->rowCount() or die('创建管理员时出错</div></body></html>');
            $user_id = $db->lastInsertId();
            echo '<span class="green">OK</span> - 管理员已设置<br />';

            db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='emailadmina'", array ($meil));
            db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='copyright'", array (trim($_POST['wcopyright'])));
            db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='homeurl'", array ($hom));
            echo '<span class="green">OK</span> - 设置已导入<br />';

            $file = file("data/vopros.txt");
            $count = count($file);
            for ($i = 0; $i < $count; $i++) {
                $tx = explode("||", $file[$i]);
                db_query("INSERT INTO `vik` SET
				`vopros`=?,
				`otvet`=?
				", array (trim($tx[0]), trim($tx[1])));
            }
            echo '<span class="green">OK</span> - 问答题库已导入（' . $i . ' 个问题）</ul>';
            echo '<br /><h2 class="green">安装完成</h2>';
            echo '<ul>如有需要，您可以安装 <a href="index.php?act=demo">演示数据</a><br />这对刚开始建站的用户可能有帮助。<br />将向数据库写入一些初始设置和内容。</ul>';
            echo
            '<br /><h2 class="red">别忘了：</h2><ul><li>修改 incfiles 文件夹权限为 755</li><li>修改 incfiles/db.php 文件权限为 644</li><li>删除网站中的 install 文件夹</li></ul>';
            echo '<hr /><a href="../login.php">进入网站</a>';
        }
        else {
            echo $error;
            echo '<br /><span class="red">Error!</span><br />创建数据表时出错。<br />无法继续。';
        }
        break;

    case 'demo' :
        require_once ("../incfiles/db.php");
        require_once ("../incfiles/func.php");
        $db = db_connect($db_host, $db_user, $db_pass, $db_name) or die('cannot connect to db');
        $error = '';
        $query = fread(fopen('data/demo.sql', 'r'), filesize('data/demo.sql'));
        $pieces = split_sql($query);
        for ($i = 0; $i < count($pieces); $i++) {
            $pieces[$i] = trim($pieces[$i]);
            if (!empty ($pieces[$i]) && $pieces[$i] != "#") {
                if ($db->exec($pieces[$i]) === false) {
                    $error = $error . $db->errorInfo()[2] . '<br />';
                }
            }
        }
        if (empty ($error)) {
            echo '<span class="green">OK</span> - 演示数据已安装<br />';
        }
        else {
            echo $error;
            echo '<br /><span class="red">Error!</span><br />安装演示数据时出现错误。<br />';
        }
        echo "恭喜！安装完成。<br />别忘了：<br />1) 修改 incfiles 文件夹权限为 755<br />2) 修改 incfiles/db.php 文件权限为 644<br />3) 删除网站中的 install 文件夹。<br />";
        echo "<p style='step'><a class='button' href='../login.php'>进入网站</a></p>";
        break;

    case "admin" :
        $dhost = trim($_POST['host']);
        $duser = trim($_POST['user']);
        $dpass = trim($_POST['pass']);
        $dname = trim($_POST['name']);
        $text = "<?php\r\n\r\n" . "defined('_IN_JOHNCMS') or die ('Error: restricted access');\r\n\r\n" . "$" . "db_host=\"$dhost\";\r\n" . "$" . "db_user=\"$duser\";\r\n" . "$" . "db_pass=\"$dpass\";\r\n" . "$" . "db_name=\"$dname\";\r\n"
        . "\r\n?>";
        $fp = @ fopen("../incfiles/db.php", "w");
        fputs($fp, $text);
        fclose($fp);
        $_SESSION['install'] = 1;
        echo '<p>创建系统管理员</p>';
        echo '<form method="post" action="index.php?act=set">';
        echo '<p><b>您的昵称</b><br/><input name="wnickadmina" maxlength="50" value="Admin" /></p>';
        echo '<p><b>您的密码</b><br/><input name="wpassadmina" maxlength="50" value="password" /></p>';
        echo '<p><b>您的 e-mail</b><br/><input name="wemailadmina" maxlength="50" /></p>';
        echo '<p><b>版权信息</b><br/><input name="wcopyright" maxlength="100" /></p>';
        echo '<p><b>网站首页</b> 末尾不带斜杠<br/><input name="whome" maxlength="100" value="http://' . $_SERVER["SERVER_NAME"] . '" /></p>';
        echo '<hr /><input value="继续" type="submit" class="button" /></form>';
        break;

    case 'db' :
        echo '<form action="index.php?act=admin" method="post">';
        echo
        '<p>请在下方填写数据库连接设置 MySQL.<br />如果不确定，请联系您的主机服务商。</p>';
        echo '<p><b>服务器地址</b><br /><input type="text" name="host" value="localhost"/></p>';
        echo '<p><b>数据库名</b><br /><input type="text" name="name" value="johncms"/></p>';
        echo '<p><b>用户名</b><br /><input type="text" name="user" value="root"/></p>';
        echo '<p><b>MySQL 密码</b><br /><input type="text" name="pass"/></p>';
        echo '<hr /><input type="submit" class="button" value="继续"/></form>';
        break;

    case 'check' :
        $err = false;
        echo '<h2>设置 PHP</h2><ul>';
        if (version_compare(phpversion(), '8.0.0', '>=')) {
            echo '<div><span class="green">OK</span> - 版本 PHP ' . phpversion() . '</div>';
        }
        else {
            $err = 1;
            echo '<div><span class="red">错误！- 版本 PHP ' . phpversion() . ' 已过时，系统不支持。</span></div>';
        }
        if (ini_get('arg_separator.output') == '&amp;') {
            echo '<div><span class="green">OK</span> - arg_separator.output "&amp;amp;"</div>';
        }
        else {
            $err = 2;
            echo '<div><span class="red">注意！ - arg_separator.output "' . htmlentities(ini_get('arg_separator.output')) . '"</span><br />';
            echo
            '<span class="gray">您可以继续安装，但强烈建议将此参数设为 "&amp;amp;",<br /> 否则以下内容中的超链接将无法正确处理： xHTML.</span></div>';
        }

        echo '</ul><br /><h2>扩展 PHP</h2><ul>';
        foreach (array('pdo_mysql', 'gd', 'zlib', 'zip', 'iconv') as $ext) {
            if (extension_loaded($ext)) {
                echo '<div><span class="green">OK</span> - ' . $ext . '</div>';
            }
            else {
                $err = 1;
                echo '<div><span class="red">错误！- 扩展 "' . $ext . '" 未加载</span></div>';
            }
        }
        if (extension_loaded('mbstring')) {
            echo '<div><span class="green">OK</span> - mb_string</div>';
        }
        else {
            $err = 1;
            echo '<div><span class="red">错误！- 扩展 "mbstring" 未加载</span><br />';
            echo
            '<span class="gray">如果您在本地使用以下环境测试网站： "Denwer", 该环境默认未启用此扩展。<br />';
            echo
            '您需要（对于 Denwer）打开文件 php.ini, 它位于文件夹 /usr/local/php5 （或 php4，取决于版本），然后修改这一行 ;extension=php_mbstring.dll 删除行首的分号。</span></div>';
        }

        function permissions($filez) {
            $filez = @ decoct(@ fileperms("../$filez")) % 1000;
            return $filez;
        }
        $cherr = '';

        $arr = array('files/avatar/', 'files/photo/', 'cache/', 'incfiles/', 'gallery/foto/', 'gallery/temp/', 'library/files/', 'library/temp/', 'pratt/', 'forum/files/', 'forum/temtemp/', 'download/arctemp/', 'download/files/', 'download/graftemp/', 'download/screen/',
        'download/mp3temp/', 'download/upl/');
        foreach ($arr as $v) {
            if (permissions($v) < 777) {
                $cherr = $cherr . '<div class="smenu"><span class="red">错误！ - ' . $v . '</span><br /><span class="gray">需要设置访问权限 777。</span></div>';
                $err = 1;
            }
            else {
                $cherr = $cherr . '<div class="smenu"><span class="green">OK</span> - ' . $v . '</div>';
            }
        }

        $arr = array('library/java/textfile.txt', 'library/java/META-INF/MANIFEST.MF');
        foreach ($arr as $v) {
            if (permissions($v) < 666) {
                $cherr = $cherr . '<div class="smenu"><span class="red">错误！ - ' . $v . '</span><br/><span class="gray">需要设置访问权限 666。</span></div>';
                $err = 1;
            }
            else {
                $cherr = $cherr . '<div class="smenu"><span class="green">OK</span> - ' . $v . '</div>';
            }
        }

        echo '</ul><br /><h2>访问权限</h2><ul>';
        echo $cherr;
        echo '</ul><hr />';
        switch ($err) {
            case '1' :
                echo '<span class="red">注意！</span> 存在严重错误！<br />修复之前无法继续安装。';
                echo '<p clss="step"><a class="button" href="index.php?act=check">重新检查</a></p>';
                break;

            case '2' :
                echo
                '<span class="red">注意！</span> 配置存在问题！<br />您可以继续安装，但不保证系统能正常运行。';
                echo '<p class="step"><a class="button" href="index.php?act=check">重新检查</a> <a class="button" href="index.php?act=db">继续安装</a></p>';
                break;

            default :
                echo '<span class="green">很好！</span><br />所有设置都正确。<p><a class="button" href="index.php?act=db">继续安装</a></p>';
        }
        break;

    default :
        echo
        '<h2>欢迎使用 JohnCMS</h2><ul>
		<li>开始安装前，强烈建议先阅读以下文件中的说明： <a href="../install.txt">install.txt</a><br />
        与上一版本相比的更新内容见文件 <a href="../version.txt">version.txt</a></li>
        <li>安装和使用本程序 JohnCMS, 即表示完全同意以下条款： <a href="../license.txt">许可协议</a></li>';
        echo '</ul><hr /><a class="button" href="index.php?act=check">开始安装</a>';
        break;
}

echo '</body></html>';

function split_sql($sql) {
    $sql = trim($sql);
    $sql = preg_replace("/\n#[^\n]*\n/", "\n", $sql);
    $buffer = array();
    $ret = array();
    $in_string = false;
    for ($i = 0; $i < strlen($sql) - 1; $i++) {
        if ($sql[$i] == ";" && !$in_string) {
            $ret[] = substr($sql, 0, $i);
            $sql = substr($sql, $i + 1);
            $i = 0;
        }
        if ($in_string && ($sql[$i] == $in_string) && $buffer[1] != "\\") {
            $in_string = false;
        }
        elseif (!$in_string && ($sql[$i] == '"' || $sql[$i] == "'") && (!isset ($buffer[0]) || $buffer[0] != "\\")) {
            $in_string = $sql[$i];
        }
        if (isset ($buffer[1])) {
            $buffer[0] = $buffer[1];
        }
        $buffer[1] = $sql[$i];
    }
    if (!empty ($sql)) {
        $ret[] = $sql;
    }
    return ($ret);
}

?>