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

Error_Reporting(E_ALL & ~ E_NOTICE);
mb_internal_encoding('UTF-8');
@ ini_set('arg_separator.output', '&amp;');
@ ini_set('session.use_trans_sid', '0');
foreach (array (&$_GET, &$_POST, &$_COOKIE, &$_REQUEST) as &$input) {
    foreach ($input as $key => $val) {
        if (is_array($val) !== in_array($key, array ('delch', 'moder', 'users', 'rz'), true))
            unset ($input[$key]);
        elseif (is_array($val))
            $input[$key] = array_filter($val, 'is_scalar');
    }
}
unset ($input);
$_FILES = array_filter($_FILES, function ($file) { return !is_array($file['name']); });

if (!isset ($rootpath))
    $rootpath = '../';
$headmod = $headmod ?? '';
$cookie_path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'], substr_count($rootpath, '../') + 1));

$id = isset ($_REQUEST['id']) ? abs(intval($_REQUEST['id'])) : false;
$page = isset ($_REQUEST['page']) && intval($_REQUEST['page']) > 0 ? intval($_REQUEST['page']) : 1;
$start = isset ($_GET['start']) ? abs(intval($_GET['start'])) : 0;
$act = isset ($_GET['act']) ? trim($_GET['act']) : '';
$mod = isset ($_GET['mod']) ? trim($_GET['mod']) : '';
$do = isset ($_GET['do']) ? trim($_GET['do']) : '';
$agn = htmlentities(substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255), ENT_QUOTES);

require_once ($rootpath . 'incfiles/class_ipinit.php');
$ipinit = new ipinit();
$ip_raw = $ipinit->ip;
unset ($ipinit);

session_name("SESID");
session_set_cookie_params(array ('samesite' => 'Lax', 'httponly' => true));
session_start();

if (!is_file($rootpath . 'incfiles/db.php')) {
    if (is_dir($rootpath . 'install'))
        header('Location: ' . $rootpath . 'install/');
    else
        echo '系统尚未安装';
    exit;
}
require_once ($rootpath . 'incfiles/db.php');
require_once ($rootpath . 'incfiles/func.php');
$db = db_connect($db_host, $db_user, $db_pass, $db_name) or die('无法连接数据库');
$ipl = ip_hex($ip_raw) ?: '';
$ipp = ip_str($ipl);

$res = db_query("SELECT `ban_type`, `link` FROM `cms_ban_ip` WHERE ? BETWEEN `ip1` AND `ip2` LIMIT 1", array ($ipl))->fetch();
if ($res) {
    switch ($res['ban_type']) {
        case 3 :
            $regban = true;
            break;
        case 2 :
            if (!empty ($res['link'])) {
                header("Location: " . html_entity_decode($res['link'], ENT_QUOTES, 'UTF-8'));
                exit;
            }
        default :
            header("HTTP/1.0 404 Not Found");
            exit;
    }
}

$user_id = false;
$user_ps = false;
$rights = 0;

$set = $db->query("SELECT `key`, `val` FROM `cms_settings`")->fetchAll(PDO::FETCH_KEY_PAIR);
$emailadmina = $set['emailadmina'];
$sdvigclock = $set['sdvigclock'];
$copyright = $set['copyright'];
$home = (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? $_SERVER['REQUEST_SCHEME'] ?? '') === 'https' ? 'https://' : 'http://') . preg_replace('~^[a-z]+://~i', '', $set['homeurl']);
$ras_pages = 'txt';
$admp = $set['admp'];
$flsz = $set['flsz'];

$set_user = array();
$set_user['sdvig'] = 0;
$set_user['smileys'] = 1;
$set_user['kmess'] = 10;
$set_user['quick_go'] = 1;
$set_user['avatar'] = 1;
$set_user['skin'] = $set['skindef'];
$kmess = $set_user['kmess'];

date_default_timezone_set('Asia/Shanghai');
$realtime = time() + $sdvigclock * 3600;
$mon = date("m", $realtime);
if (substr($mon, 0, 1) == 0) {
    $mon = str_replace("0", "", $mon);
}
$day = date("d", $realtime);
if (substr($day, 0, 1) == 0) {
    $day = str_replace("0", "", $day);
}
$mesyac = array(1 => "1月", "2月", "3月", "4月", "5月", "6月", "7月", "8月", "9月", "10月", "11月", "12月");

if ($set['clean_time'] <= ($realtime - 43200)) {
    db_query("DELETE FROM `cms_guests` WHERE `lastdate` < ?", array ($realtime - 600));
    $db->query("OPTIMIZE TABLE `cms_guests`")->fetchAll();
    db_query("UPDATE `cms_settings` SET `val` = ? WHERE `key` = 'clean_time'", array ($realtime));
}

if (isset ($_SESSION['uid']) && isset ($_SESSION['ups'])) {
    $user_id = intval($_SESSION['uid']);
    $user_ps = $_SESSION['ups'];
}

elseif (isset ($_COOKIE['cuid']) && isset ($_COOKIE['cups'])) {
    $user_id = intval(base64_decode($_COOKIE['cuid']));
    $user_ps = $_COOKIE['cups'];
    $cookauth = true;
}

if ($user_id && $user_ps) {
    $datauser = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($user_id))->fetch();
    if ($datauser && isset ($cookauth)) {
        $_SESSION['uid'] = $user_id;
        $_SESSION['ups'] = $user_ps = hash_equals(md5($datauser['password']), $user_ps) ? $datauser['password'] : false;
    }
    if ($datauser && $user_ps === $datauser['password']) {
        $set_user = $datauser['set_user'] ? unserialize($datauser['set_user']) : array ();
        if (empty ($set_user)) {
            $set_user['avatar'] = 1;
            $set_user['smileys'] = 1;
            $set_user['quick_go'] = 1;
            $set_user['gzip'] = 1;
            $set_user['online'] = 1;
            $set_user['movings'] = 1;
            $set_user['digest'] = 1;
            $set_user['sdvig'] = 0;
            $set_user['kmess'] = 10;
            $set_user['skin'] = 'default';
        }
        $kmess = (int) $set_user['kmess'];
        $login = $datauser['name'];
        $rights = $datauser['rights'];

        $req = db_query("SELECT `ban_type` FROM `cms_ban_users` WHERE `user_id` = ? AND `ban_time` > ?", array ($user_id, $realtime));
        if ($req->rowCount()) {
            $rights = 0;
            $ban = array_fill_keys($req->fetchAll(PDO::FETCH_COLUMN), 1);
        }
        if ($datauser['lastdate'] < ($realtime - 3600) && $set_user['digest'] && $headmod == 'mainpage')
            header('Location: ' . $home . '/index.php?act=digest&last=' . $datauser['lastdate']);
    }
    else {
        unset ($_SESSION['uid']);
        unset ($_SESSION['ups']);
        $cookie = array ('expires' => time() - 3600, 'path' => $cookie_path, 'samesite' => 'Lax', 'httponly' => true);
        setcookie('cuid', '', $cookie);
        setcookie('cups', '', $cookie);
        $user_id = false;
        $user_ps = false;
    }
}

$start = isset ($_REQUEST['page']) ? $page * $kmess - $kmess : $start;

if ($set['gzip'] && @ extension_loaded('zlib')) {
    @ ini_set('zlib.output_compression_level', 3);
    ob_start('ob_gzhandler');
}
else {
    ob_start();
}
ob_start(function ($out) {
    return preg_match('~^content-type:.*xml~im', implode("\n", headers_list())) ? preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]|\xEF\xBF[\xBE\xBF]/', '', $out) : $out;
});

?>