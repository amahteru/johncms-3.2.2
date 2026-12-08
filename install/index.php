<?php

define('_IN_JOHNCMS', 1);
session_start();
$act = $_GET['act'] ?? '';
if (file_exists('../incfiles/db.php') && empty($_SESSION['install']) && !($act === 'demo' && !empty($_SESSION['install_demo'])))
    die('系统已安装。如需重新安装，请先删除 incfiles/db.php 文件');

echo '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">' . "\n";
echo '<html xmlns="http://www.w3.org/1999/xhtml">' . "\n";
echo "<title>JohnCMS 3.2.2 - 安装向导</title>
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

switch ($act) {
    case 'set' :
        echo '<h2>系统安装</h2><ul>';
        $log = trim($_POST['wnickadmina'] ?? '');
        $par = trim($_POST['wpassadmina'] ?? '');
        $set_err = array();
        if ($log === '') {
            $set_err[] = '管理员昵称不能为空';
        }
        if (mb_strlen($par, 'UTF-8') < 3 || mb_strlen($par, 'UTF-8') > 50) {
            $set_err[] = '管理员密码长度须在 3 到 50 个字符之间';
        }
        if (!empty($set_err)) {
            foreach ($set_err as $err_msg) {
                echo '<span class="red">错误！</span> - ' . $err_msg . '<br />';
            }
            echo '</ul><p><a class="button" href="javascript:history.back()">返回重试</a></p>';
            break;
        }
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

            $latlog = rus_lat(mb_strtolower($log, 'UTF-8'));
            $par1 = password_hash($par, PASSWORD_DEFAULT);
            $meil = trim($_POST['wemailadmina'] ?? '');
            $hom = trim($_POST['whome'] ?? '');
            $brow = $_SERVER["HTTP_USER_AGENT"] ?? '';
            $ip = ip2long($_SERVER["REMOTE_ADDR"] ?? '') ?: 0;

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
			`preg`='1'", array ($log, $latlog, $par1, time(), time(), $meil, $hom, $ip, $brow))->rowCount() or die('管理员配置失败</div></body></html>');
            $user_id = $db->lastInsertId();
            echo '<span class="green">OK</span> - 管理员已配置<br />';

            db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='emailadmina'", array ($meil));
            db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='copyright'", array (trim($_POST['wcopyright'] ?? '')));
            db_query("UPDATE `cms_settings` SET `val`=? WHERE `key`='homeurl'", array ($hom));
            echo '<span class="green">OK</span> - 系统设置已导入<br />';

            $file = file("data/vopros.txt");
            $count = count($file);
            for ($i = 0; $i < $count; $i++) {
                $tx = explode("||", $file[$i]);
                db_query("INSERT INTO `vik` SET
				`vopros`=?,
				`otvet`=?
				", array (trim($tx[0]), trim($tx[1])));
            }
            unset($_SESSION['install']);
            $_SESSION['install_demo'] = 1;
            echo '<span class="green">OK</span> - 问答题库已导入（共 ' . $i . ' 道题）</ul>';
            echo '<br /><h2 class="green">安装完成</h2>';
            echo '<ul>如有需要，您还可以安装 <a href="index.php?act=demo">演示数据</a><br />这对刚开始建站的用户很有帮助。<br />将在数据库中写入部分初始内容与演示板块。</ul>';
            echo
            '<br /><h2 class="red">请勿忘记：</h2><ul><li>将 incfiles 目录权限改为 755</li><li>将 incfiles/db.php 文件权限改为 644</li><li>删除网站中的 install 目录</li></ul>';
            echo '<hr /><a href="../login.php">进入网站</a>';
        }
        else {
            echo $error;
            echo '<br /><span class="red">错误！</span><br />创建数据表时发生错误。<br />无法继续安装。';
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
            echo '<br /><span class="red">错误！</span><br />安装演示数据时发生错误。<br />';
        }
        unset($_SESSION['install'], $_SESSION['install_demo']);
        echo "恭喜！安装已全部完成。<br />请勿忘记：<br />1) 将 incfiles 目录权限改为 755<br />2) 将 incfiles/db.php 文件权限改为 644<br />3) 删除网站中的 install 目录。<br />";
        echo "<p style='step'><a class='button' href='../login.php'>进入网站</a></p>";
        break;

    case "admin" :
        $dhost = trim($_POST['host'] ?? '');
        $duser = trim($_POST['user'] ?? '');
        $dpass = trim($_POST['pass'] ?? '');
        $dname = trim($_POST['name'] ?? '');
        $text = "<?php\r\n\r\n"
            . "defined('_IN_JOHNCMS') or die ('Error: restricted access');\r\n\r\n"
            . '$db_host = ' . var_export($dhost, true) . ";\r\n"
            . '$db_user = ' . var_export($duser, true) . ";\r\n"
            . '$db_pass = ' . var_export($dpass, true) . ";\r\n"
            . '$db_name = ' . var_export($dname, true) . ";\r\n"
            . "\r\n?>";
        $fp = @ fopen("../incfiles/db.php", "w");
        if ($fp === false) {
            echo '<p><span class="red">错误！</span>无法写入 <b>incfiles/db.php</b>，请检查 <b>incfiles</b> 目录权限。</p>';
            echo '<p><a class="button" href="index.php?act=db">返回重试</a></p>';
            break;
        }
        fputs($fp, $text);
        fclose($fp);
        $_SESSION['install'] = 1;
        echo '<p>创建系统管理员</p>';
        echo '<form method="post" action="index.php?act=set">';
        echo '<p><b>管理员昵称</b><br/><input name="wnickadmina" maxlength="50" value="Admin" /></p>';
        echo '<p><b>管理员密码</b><br/><input name="wpassadmina" maxlength="50" value="password" /></p>';
        echo '<p><b>管理员邮箱</b><br/><input name="wemailadmina" maxlength="50" /></p>';
        echo '<p><b>站点版权信息</b><br/><input name="wcopyright" maxlength="100" /></p>';
        echo '<p><b>站点首页地址</b>（末尾不要加斜杠）<br/><input name="whome" maxlength="100" value="http://' . $_SERVER["SERVER_NAME"] . '" /></p>';
        echo '<hr /><input value="继续" type="submit" class="button" /></form>';
        break;

    case 'db' :
        echo '<form action="index.php?act=admin" method="post">';
        echo
        '<p>请在下方填写 MySQL 数据库连接参数。<br />如果不确定，请联系您的主机服务商。</p>';
        echo '<p><b>服务器地址</b><br /><input type="text" name="host" value="localhost"/></p>';
        echo '<p><b>数据库名称</b><br /><input type="text" name="name" value="johncms"/></p>';
        echo '<p><b>用户名</b><br /><input type="text" name="user" value="root"/></p>';
        echo '<p><b>MySQL 密码</b><br /><input type="text" name="pass"/></p>';
        echo '<hr /><input type="submit" class="button" value="继续"/></form>';
        break;

    case 'check' :
        $err = false;
        echo '<h2>PHP 配置检查</h2><ul>';
        if (version_compare(phpversion(), '8.0.0', '>=')) {
            echo '<div><span class="green">OK</span> - PHP 版本 ' . phpversion() . '</div>';
        }
        else {
            $err = 1;
            echo '<div><span class="red">错误！- PHP 版本 ' . phpversion() . ' 过旧，系统不支持。</span></div>';
        }
        if (ini_get('arg_separator.output') == '&amp;') {
            echo '<div><span class="green">OK</span> - arg_separator.output "&amp;amp;"</div>';
        }
        else {
            $err = 2;
            echo '<div><span class="red">注意！- arg_separator.output "' . htmlentities(ini_get('arg_separator.output')) . '"</span><br />';
            echo
            '<span class="gray">您可以继续安装，但强烈建议将该参数设为 "&amp;amp;"，<br />否则 xHTML 中的超链接可能无法正确处理。</span></div>';
        }

        echo '</ul><br /><h2>PHP 扩展检查</h2><ul>';
        foreach (array('pdo_mysql', 'gd', 'zlib', 'zip', 'iconv') as $ext) {
            if (extension_loaded($ext)) {
                echo '<div><span class="green">OK</span> - ' . $ext . '</div>';
            }
            else {
                $err = 1;
                echo '<div><span class="red">错误！- 未加载扩展 "' . $ext . '"</span></div>';
            }
        }
        if (extension_loaded('mbstring')) {
            echo '<div><span class="green">OK</span> - mb_string</div>';
        }
        else {
            $err = 1;
            echo '<div><span class="red">错误！- 未加载扩展 "mbstring"</span><br />';
            echo
            '<span class="gray">如果您在本地使用 Denwer 环境测试站点，其默认配置未启用此扩展。<br />';
            echo
            '请在 Denwer 的 /usr/local/php5（或 php4，视版本而定）目录中打开 php.ini，找到 ;extension=php_mbstring.dll 这一行并去掉行首分号。</span></div>';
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
                $cherr = $cherr . '<div class="smenu"><span class="red">错误！- ' . $v . '</span><br /><span class="gray">需要将访问权限设为 777。</span></div>';
                $err = 1;
            }
            else {
                $cherr = $cherr . '<div class="smenu"><span class="green">OK</span> - ' . $v . '</div>';
            }
        }

        $arr = array('library/java/textfile.txt', 'library/java/META-INF/MANIFEST.MF');
        foreach ($arr as $v) {
            if (permissions($v) < 666) {
                $cherr = $cherr . '<div class="smenu"><span class="red">错误！- ' . $v . '</span><br/><span class="gray">需要将访问权限设为 666。</span></div>';
                $err = 1;
            }
            else {
                $cherr = $cherr . '<div class="smenu"><span class="green">OK</span> - ' . $v . '</div>';
            }
        }

        echo '</ul><br /><h2>目录与文件权限</h2><ul>';
        echo $cherr;
        echo '</ul><hr />';
        switch ($err) {
            case '1' :
                echo '<span class="red">注意！</span>存在严重错误！<br />修复这些错误之前无法继续安装。';
                echo '<p clss="step"><a class="button" href="index.php?act=check">重新检查</a></p>';
                break;

            case '2' :
                echo
                '<span class="red">注意！</span>配置存在警告项！<br />您可以继续安装，但无法保证系统完全正常运行。';
                echo '<p class="step"><a class="button" href="index.php?act=check">重新检查</a> <a class="button" href="index.php?act=db">继续安装</a></p>';
                break;

            default :
                echo '<span class="green">检查通过！</span><br />所有配置均符合要求。<p><a class="button" href="index.php?act=db">继续安装</a></p>';
        }
        break;

    default :
        echo
        '<h2>欢迎使用 JohnCMS</h2><ul>
		<li>开始安装前，强烈建议先阅读安装说明文件 <a href="../install.txt">install.txt</a><br />
        相较上一版本的更新日志位于 <a href="../version.txt">version.txt</a></li>
        <li>安装和使用 JohnCMS 程序即表示您完全同意 <a href="../license.txt">许可协议</a> 条款</li>';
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