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

function db_connect($host, $user, $pass, $name) {
    $host = explode(':', $host, 2);
    try {
        $db = new PDO('mysql:host=' . $host[0] . (isset($host[1]) ? ';port=' . $host[1] : '') . ';dbname=' . $name . ';charset=utf8mb4', $user, $pass, array (
            PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_STRINGIFY_FETCHES => true
        ));
    }
    catch (PDOException $e) {
        return false;
    }
    $db->exec("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
    return $db;
}

function db_query($sql, $params = array ()) {
    global $db;
    $st = $db->prepare($sql);
    $st->execute($params);
    return $st;
}

function counters() {
    global $headmod;
    $req = db_query("SELECT * FROM `cms_counters` WHERE `switch` = '1' ORDER BY `sort` ASC");
    if ($req->rowCount() > 0) {
        while ($res = $req->fetch()) {
            $link1 = ($res['mode'] == 1 || $res['mode'] == 2) ? $res['link1'] : $res['link2'];
            $link2 = $res['mode'] == 2 ? $res['link1'] : $res['link2'];
            $count = ($headmod == 'mainpage') ? $link1 : $link2;
            if (!empty($count))
                echo $count;
        }
    }
}

function usersonline() {
    global $realtime, $user_id, $home;
    $users = db_query("SELECT COUNT(*) FROM `users` WHERE `lastdate` > ?", array ($realtime - 300))->fetchColumn();
    $guests = db_query("SELECT COUNT(*) FROM `cms_guests` WHERE `lastdate` > ?", array ($realtime - 300))->fetchColumn();
    return ($user_id ? '<a href="' . $home . '/str/online.php">在线：' . $users . ' / ' . $guests . '</a>' : '在线：' . $users . ' / ' . $guests);
}

function zipcount() {
    global $set;
    if ($set['gzip']) {
        $Contents = ob_get_contents();
        $gzib_file = strlen($Contents);
        $gzib_file_out = strlen(gzcompress($Contents, 9));
        $gzib_pro = round(100 - (100 / ($gzib_file / $gzib_file_out)), 1);
        echo '<div>压缩已开启 (' . $gzib_pro . '%)</div>';
    } else {
        echo '<div>压缩已关闭</div>';
    }
}

function timeonline() {
    global $realtime, $datauser, $user_id;
    if ($user_id)
        echo '<div>在线时长：' . gmdate('H:i:s', ($realtime - $datauser['sestime'])) . '</div>';
}

function forum_new($mod = 0) {
    global $user_id, $rights;
    if ($user_id) {
        $req = db_query("SELECT COUNT(*) FROM `forum`
        LEFT JOIN `cms_forum_rdm` ON `forum`.`id` = `cms_forum_rdm`.`topic_id` AND `cms_forum_rdm`.`user_id` = ?
        WHERE `forum`.`type`='t'" . ($rights >= 7 ? "" : " AND `forum`.`close` != '1'") . "
        AND (`cms_forum_rdm`.`topic_id` Is Null
        OR `forum`.`time` > `cms_forum_rdm`.`time`)", array ($user_id));
        $total = $req->fetchColumn();
        if ($mod)
            echo '<p><a href="index.php?act=new">未读主题</a>&nbsp;' . ($total ? '<span class="red">(<b>' . $total . '</b>)</span>' : '') . '</p>';
        else
            return $total;
    } else {
        if ($mod)
            echo '<p><a href="index.php?act=new">最新 10 个主题</a></p>';
        else
            return false;
    }
}

function kuser() {
    global $realtime;
    $total = db_query("SELECT COUNT(*) FROM `users`")->fetchColumn();
    $res = db_query("SELECT COUNT(*) FROM `users` WHERE `datereg` > ?", array ($realtime - 86400))->fetchColumn();
    if ($res > 0)
        $total .= '&nbsp;<span class="red">+' . $res . '</span>';
    return $total;
}

function wfrm() {
    global $user_id, $rights, $home;
    $total_thm = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 't'" . ($rights >= 7 ? "" : " AND `close` != '1'"))->fetchColumn();
    $total_msg = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'm'" . ($rights >= 7 ? "" : " AND `close` != '1'"))->fetchColumn();
    $out = $total_thm . '&nbsp;/&nbsp;' . $total_msg . '';
    if ($user_id) {
        $new = forum_new();
        if ($new)
            $out .= '&nbsp;/&nbsp;<span class="red"><a href="' . $home . '/forum/index.php?act=new">+' . $new . '</a></span>';
    }
    return $out;
}

function dload() {
    global $realtime, $home;
    $total = db_query("SELECT COUNT(*) FROM `download` WHERE `type` = 'file'")->fetchColumn();
    $old = $realtime - (3 * 24 * 3600);
    $new = db_query("SELECT COUNT(*) FROM `download` WHERE `time` > ? AND `type` = 'file'", array ($old))->fetchColumn();
    if ($new > 0)
        $total .= '&nbsp;/&nbsp;<span class="red"><a href="' . $home . '/download/?act=new">+' . $new . '</a></span>';
    return $total;
}

function fgal($mod = 0) {
    global $realtime, $home;
    $old = $realtime - (3 * 24 * 3600);
    $new = db_query("SELECT COUNT(*) FROM `gallery` WHERE `time` > ? AND `type` = 'ft'", array ($old))->fetchColumn();
    if ($mod == 0) {
        $total = db_query("SELECT COUNT(*) FROM `gallery` WHERE `type` = 'ft'")->fetchColumn();
        $out = $total;
        if ($new > 0)
            $out .= '&nbsp;/&nbsp;<span class="red"><a href="' . $home . '/gallery/index.php?act=new">+' . $new . '</a></span>';
    } else {
        $out = $new;
    }
    return $out;
}

function stlib() {
    global $realtime, $rights, $home;
    $countf = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'bk' AND `moder` = '1'")->fetchColumn();
    $old = $realtime - (3 * 24 * 3600);
    $countf1 = db_query("SELECT COUNT(*) FROM `lib` WHERE `time` > ? AND `type` = 'bk' AND `moder` = '1'", array ($old))->fetchColumn();
    $out = $countf;
    if ($countf1 > 0)
        $out = $out . '&nbsp;/&nbsp;<span class="red"><a href="' . $home . '/library/index.php?act=new">+' . $countf1 . '</a></span>';
    $countm = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'bk' AND `moder` = '0'")->fetchColumn();

    if (($rights == 5 || $rights >= 6) && $countm > 0)
        $out = $out . "/<a href='" . $home . "/library/index.php?act=moder'><font color='#FF0000'> 待审：$countm</font></a>";
    return $out;
}

function wch($id = false, $mod = false) {
    global $realtime;
    $place = $mod ? "LIKE 'chat%'" : ($id ? "= 'chat," . intval($id) . "'" : "= 'chat'");
    return db_query("SELECT COUNT(*) FROM `users` WHERE `lastdate` >= ? AND `place` " . $place, array ($realtime - 300))->fetchColumn();
}

function gbook($mod = 0) {
    global $realtime, $rights;
    switch ($mod) {
        case 1:
            $count = db_query("SELECT COUNT(*) FROM `guest` WHERE `adm`='0' AND `time` > ?", array ($realtime - 86400))->fetchColumn();
            break;
        case 2:
            if ($rights >= 1)
                $count = db_query("SELECT COUNT(*) FROM `guest` WHERE `adm`='1' AND `time` > ?", array ($realtime - 86400))->fetchColumn();
            break;
        default:
            $count = db_query("SELECT COUNT(*) FROM `guest` WHERE `adm`='0' AND `time` > ?", array ($realtime - 86400))->fetchColumn();
            if ($rights >= 1) {
                $req = db_query("SELECT COUNT(*) FROM `guest` WHERE `adm`='1' AND `time`>?", array ($realtime - 86400));
                $count = $count . '&nbsp;/&nbsp;<span class="red"><a href="str/guest.php?act=ga&amp;do=set">' . $req->fetchColumn() . '</a></span>';
            }
    }
    return $count;
}

function tags($var = '') {
    $var = preg_replace_callback('#\[php\](.*?)\[\/php\]#s', function ($m) { return highlight($m[1]); }, str_replace("]\n", "]", $var));
    $html = array (
        'b' => '<span style="font-weight: bold;">',
        'i' => '<span style="font-style:italic;">',
        'u' => '<span style="text-decoration:underline;">',
        's' => '<span style="text-decoration: line-through;">',
        'red' => '<span style="color:red">',
        'green' => '<span style="color:green">',
        'blue' => '<span style="color:blue">',
        'c' => '<div class="quote">'
    );
    $parts = preg_split('~(\[(?:/?(?:b|i|u|s|red|green|blue|c)|url=https?://[^\[\]<>]+|/url)\])~i', $var, -1, PREG_SPLIT_DELIM_CAPTURE);
    $total = count($parts);
    $open = array ();
    $opened = array ();
    for ($i = 1; $i < $total; $i += 2) {
        preg_match('~^\[(/?)([a-z]+)~i', $parts[$i], $m);
        $tag = strtolower($m[2]);
        if (!$m[1]) {
            $open[] = array ($tag, $i);
            $opened[$tag] = ($opened[$tag] ?? 0) + 1;
            continue;
        }
        if (empty($opened[$tag]))
            continue;
        do {
            list($name, $n) = array_pop($open);
            --$opened[$name];
        } while ($name != $tag);
        if ($tag == 'url') {
            for ($k = $n + 1; $k < $i; $k += 2)
                $parts[$k] = str_replace(':', '&#58;', $parts[$k]);
            $parts[$n] = '<a href="' . str_replace(':', '&#58;', substr($parts[$n], 5, -1)) . '">';
            $parts[$i] = '</a>';
        } else {
            $parts[$n] = $html[$tag];
            $parts[$i] = $tag == 'c' ? '</div>' : '</span>';
        }
    }
    for ($i = 0; $i < $total; $i += 2)
        $parts[$i] = preg_replace_callback('~https?://(www.)?[0-9a-z\.-]+\.[0-9a-z]{2,6}[0-9a-zA-Z/\?\.\~&amp;_=/%-:#]*~', 'url_replace', $parts[$i]);
    $var = implode('', $parts);
    return $var;
}

function highlight($php) {
    $php = strtr($php, array (
        "<br />\r\n" => "\n",
        "<br />\n" => "\n",
        '<br />' => "\n",
        '<br/>' => "\n",
        '\\' => 'slash_JOHNCMS'
    ));
    $php = html_entity_decode(trim($php), ENT_QUOTES, 'UTF-8');
    $php = substr($php, 0, 2) != "<?" ? $php = "<?php\n" . $php . "\n?>" : $php;
    $php = highlight_string(stripslashes($php), true);
    $php = strtr($php, array (
        'slash_JOHNCMS' => '&#92;',
        ':' => '&#58;',
        '[' => '&#91;',
        '&nbsp;' => ' ',
        "\n" => '<br />'
    ));
    return '<div class="phpcode">' . $php . '</div>';
}

function url_replace($m) {
    $url = str_replace(':', '&#58;', $m[0]);
    return '<a href="' . $url . '">' . $url . '</a>';
}

function notags($var = '') {
    $var = strtr($var, array (
        '[green]' => '',
        '[/green]' => '',
        '[red]' => '',
        '[/red]' => '',
        '[blue]' => '',
        '[/blue]' => '',
        '[b]' => '',
        '[/b]' => '',
        '[i]' => '',
        '[/i]' => '',
        '[u]' => '',
        '[/u]' => '',
        '[s]' => '',
        '[/s]' => '',
        '[c]' => '',
        '[/c]' => ''
    ));
    return $var;
}

function antilink($var) {
    $var = strtr($var, array (
        ".ru" => "***",
        ".cn" => "***",
        ".com" => "***",
        ".net" => "***",
        ".org" => "***",
        ".info" => "***",
        ".mobi" => "***",
        ".wen" => "***",
        ".kmx" => "***",
        ".h2m" => "***"
    ));
    return $var;
}

function pagenav($base_url, $start, $max_value, $num_per_page) {
    $pgcont = 4;
    $pgcont = (int)($pgcont - ($pgcont % 2)) / 2;
    if ($start >= $max_value)
        $start = max(0, (int)$max_value - (((int)$max_value % (int)$num_per_page) == 0 ? $num_per_page : ((int)$max_value % (int)$num_per_page)));
    else
        $start = max(0, (int)$start - ((int)$start % (int)$num_per_page));
    $base_link = '<a class="navpg" href="' . strtr($base_url, array ('%' => '%%')) . 'start=%d">%s</a> ';
    $pageindex = $start == 0 ? '' : sprintf($base_link, $start - $num_per_page, '&lt;&lt;');
    if ($start > $num_per_page * $pgcont)
        $pageindex .= sprintf($base_link, 0, '1');
    if ($start > $num_per_page * ($pgcont + 1))
        $pageindex .= '<span style="font-weight: bold;"> ... </span>';
    for ($nCont = $pgcont; $nCont >= 1; $nCont--)
        if ($start >= $num_per_page * $nCont) {
            $tmpStart = $start - $num_per_page * $nCont;
            $pageindex .= sprintf($base_link, $tmpStart, $tmpStart / $num_per_page + 1);
        }
    $pageindex .= '[<b>' . ($start / $num_per_page + 1) . '</b>] ';
    $tmpMaxPages = (int)(($max_value - 1) / $num_per_page) * $num_per_page;
    for ($nCont = 1; $nCont <= $pgcont; $nCont++)
        if ($start + $num_per_page * $nCont <= $tmpMaxPages) {
            $tmpStart = $start + $num_per_page * $nCont;
            $pageindex .= sprintf($base_link, $tmpStart, $tmpStart / $num_per_page + 1);
        }
    if ($start + $num_per_page * ($pgcont + 1) < $tmpMaxPages)
        $pageindex .= '<span style="font-weight: bold;"> ... </span>';
    if ($start + $num_per_page * $pgcont < $tmpMaxPages)
        $pageindex .= sprintf($base_link, $tmpMaxPages, $tmpMaxPages / $num_per_page + 1);
    if ($start + $num_per_page < $max_value) {
        $display_page = ($start + $num_per_page) > $max_value ? $max_value : ($start + $num_per_page);
        $pageindex .= sprintf($base_link, $display_page, '&gt;&gt;');
    }
    return $pageindex;
}

function timecount($var) {
    $var = max(0, $var);
    if ($var < 86400)
        return gmdate('G:i:s', $var);
    return ($var < 172800 ? 1 : ceil($var / 86400)) . ' 天';
}

function check($str) {
    $str = htmlentities(trim((string) $str), ENT_QUOTES, 'UTF-8');
    $str = nl2br($str);
    $str = strtr($str, array (
        chr(0)=> '',
        chr(1)=> '',
        chr(2)=> '',
        chr(3)=> '',
        chr(4)=> '',
        chr(5)=> '',
        chr(6)=> '',
        chr(7)=> '',
        chr(8)=> '',
        chr(9)=> '',
        chr(10)=> '',
        chr(11)=> '',
        chr(12)=> '',
        chr(13)=> '',
        chr(14)=> '',
        chr(15)=> '',
        chr(16)=> '',
        chr(17)=> '',
        chr(18)=> '',
        chr(19)=> '',
        chr(20)=> '',
        chr(21)=> '',
        chr(22)=> '',
        chr(23)=> '',
        chr(24)=> '',
        chr(25)=> '',
        chr(26)=> '',
        chr(27)=> '',
        chr(28)=> '',
        chr(29)=> '',
        chr(30)=> '',
        chr(31)=> '',
        "\u{FFFE}" => '',
        "\u{FFFF}" => ''
    ));
    $str = str_replace("\'", "&#39;", $str);
    $str = str_replace('\\', "&#92;", $str);
    $str = str_replace("|", "I", $str);
    $str = str_replace("||", "I", $str);
    $str = str_replace("/\\\$/", "&#36;", $str);
    return $str;
}

function checkout($str, $br = 0, $tags = 0) {
    $str = htmlentities((string) $str, ENT_QUOTES, 'UTF-8');
    if ($br == 1)
        $str = nl2br($str);
    elseif ($br == 2)
        $str = str_replace("\r\n", ' ', $str);
    if ($tags == 1)
        $str = tags($str);
    elseif ($tags == 2)
        $str = notags($str);
    $str = strtr($str, array (
        chr(0)=> '',
        chr(1)=> '',
        chr(2)=> '',
        chr(3)=> '',
        chr(4)=> '',
        chr(5)=> '',
        chr(6)=> '',
        chr(7)=> '',
        chr(8)=> '',
        chr(9)=> '',
        chr(10)=> '',
        chr(11)=> '',
        chr(12)=> '',
        chr(13)=> '',
        chr(14)=> '',
        chr(15)=> '',
        chr(16)=> '',
        chr(17)=> '',
        chr(18)=> '',
        chr(19)=> '',
        chr(20)=> '',
        chr(21)=> '',
        chr(22)=> '',
        chr(23)=> '',
        chr(24)=> '',
        chr(25)=> '',
        chr(26)=> '',
        chr(27)=> '',
        chr(28)=> '',
        chr(29)=> '',
        chr(30)=> '',
        chr(31)=> '',
        "\u{FFFE}" => '',
        "\u{FFFF}" => ''
    ));
    return $str;
}

function smileys($str, $adm = 0) {
    global $rootpath;
    if ($adm == 2) {
        $array1 = array ();
        $path = $rootpath . 'smileys/simply/';
        $dir = opendir($path);
        $count = 0;
        while ($file = readdir($dir)) {
            $name = explode(".", $file);
            if ($name[1] == 'gif' || $name[1] == 'jpg' || $name[1] == 'png') {
                $array1[':' . $name[0]] = '<img src="' . $path . $file . '" alt="" />';
                ++$count;
            }
        }
        closedir($dir);
        $array3 = array ();
        $path = $rootpath . 'smileys/admin/';
        $dir = opendir($path);
        while ($file = readdir($dir)) {
            $name = explode(".", $file);
            if ($name[1] == 'gif' || $name[1] == 'jpg' || $name[1] == 'png') {
                $array3[':' . $name[0] . ':'] = '<img src="' . $path . $file . '" alt="" />';
                ++$count;
            }
        }
        $array5 = array ();
        $cat = glob($rootpath . 'smileys/user/*', GLOB_ONLYDIR);
        $total = count($cat);
        for ($i = 0; $i < $total; $i++) {
            $dir = opendir($cat[$i]);
            while ($file = readdir($dir)) {
                $name = explode(".", $file);
                if ($name[1] == 'gif' || $name[1] == 'jpg' || $name[1] == 'png') {
                    $array5[':' . $name[0] . ':'] = '<img src="' . $cat[$i] . '/' . $file . '" alt="" />';
                    ++$count;
                }
            }
            closedir($dir);
        }
        $smileys = serialize(array_merge($array1, $array5));
        $smileys_adm = serialize($array3);
        if ($fp = fopen($rootpath . 'cache/smileys_cache.dat', 'w')) {
            fputs($fp, $smileys . "\r\n" . $smileys_adm);
            fclose($fp);
            return $count;
        } else {
            return false;
        }
    } else {
        if (file_exists($rootpath . 'cache/smileys_cache.dat')) {
            $file = file($rootpath . 'cache/smileys_cache.dat');
            $smileys = unserialize(rtrim($file[0]));
            if ($adm)
                $smileys = array_merge($smileys, unserialize($file[1]));
            return strtr($str, $smileys);
        } else {
            return $str;
        }
    }
}

function display_error($error = false, $link = '') {
    if ($error) {
        $out = '<div class="rmenu"><p><b>错误！</b>';
        if (is_array($error)) {
            foreach ($error as $val)$out .= '<div>' . $val . '</div>';
        } else {
            $out .= '<br />' . $error;
        }
        $out .= '</p><p>' . $link . '</p></div>';
        return $out;
    } else {
        return false;
    }
}

function nick_chars_ok($nick) {
    return mb_check_encoding($nick, 'UTF-8') && !preg_match('/[^0-9a-z\-\@\*\(\)\?\!\~\_\=\[\]\p{Han}]/u', rus_lat(mb_strtolower($nick, 'UTF-8')));
}

function user_rename_data($old, $new, $uid) {
    $names = array (
        'privat' => array ('user', 'author', 'me', 'cont', 'ignor'),
        'chat' => array ('from', 'to'),
        'gallery' => array ('avtor'),
        'lib' => array ('avtor'),
        'download' => array ('avtor'),
        'news' => array ('avt')
    );
    foreach ($names as $table => $cols) {
        foreach ($cols as $col)
            db_query("UPDATE `" . $table . "` SET `" . $col . "` = ? WHERE `" . $col . "` = ?", array ($new, $old));
    }
    db_query("UPDATE `gallery` SET `text` = ? WHERE `type` = 'al' AND `text` = ?", array ($new, $old));
    db_query("UPDATE `forum` SET `from` = ? WHERE `user_id` = ? OR (`type` = 'a' AND `from` = ?)", array ($new, $uid, $old));
    db_query("UPDATE `guest` SET `name` = ? WHERE `user_id` = ?", array ($new, $uid));
    db_query("UPDATE `karma_users` SET `name` = ? WHERE `user_id` = ?", array ($new, $uid));
}

function rus_lat($str) {
    $str = strtr($str, array (
        'а' => 'a',
        'б' => 'b',
        'в' => 'v',
        'г' => 'g',
        'д' => 'd',
        'е' => 'e',
        'ё' => 'e',
        'ж' => 'j',
        'з' => 'z',
        'и' => 'i',
        'й' => 'i',
        'к' => 'k',
        'л' => 'l',
        'м' => 'm',
        'н' => 'n',
        'о' => 'o',
        'п' => 'p',
        'р' => 'r',
        'с' => 's',
        'т' => 't',
        'у' => 'u',
        'ф' => 'f',
        'х' => 'h',
        'ц' => 'c',
        'ч' => 'ch',
        'ш' => 'sh',
        'щ' => 'sch',
        'ъ' => "",
        'ы' => 'y',
        'ь' => "",
        'э' => 'ye',
        'ю' => 'yu',
        'я' => 'ya'
    ));
    return $str;
}

function show_user($user = array (), $status = 0, $ip = 0, $str = '', $text = '', $sub = '') {
    global $set_user, $realtime, $user_id, $admp, $home;
    $out = false;
    if (empty($user['id'])) {
        $out = '<b>游客</b>';
        if (!empty($user['name']))
            $out .= ': ' . $user['name'];
        if (!empty($str))
            $out .= ' ' . $str;
    } else {
        if ($set_user['avatar']) {
            $out .= '<table cellpadding="0" cellspacing="0"><tr><td>';
            if (file_exists(('../files/avatar/' . $user['id'] . '.png')))
                $out .= '<img src="../files/avatar/' . $user['id'] . '.png" width="32" height="32" alt="' . $user['name'] . '" />&nbsp;';
            else
                $out .= '<img src="../images/empty.png" width="32" height="32" alt="' . $user['name'] . '" />&nbsp;';
            $out .= '</td><td>';
        }
        if ($user['sex'])
            $out .= '<img src="../theme/' . $set_user['skin'] . '/images/' . ($user['sex'] == 'm' ? 'm' : 'w') . ($user['datereg'] > $realtime - 86400 ? '_new' : '') . '.png" width="16" height="16" align="middle" />&nbsp;';
        else
            $out .= '<img src="../images/del.png" width="12" height="12" align="middle" />&nbsp;';
        $out .= !$user_id || $user_id == $user['id'] ? '<b>' . $user['name'] . '</b>' : '<a href="../str/anketa.php?id=' . $user['id'] . '"><b>' . $user['name'] . '</b></a>';
        $rights = array (
            0 => '',
            1 => '(执法)',
            2 => '(聊天版主)',
            3 => '(论坛版主)',
            4 => '(下载版主)',
            5 => '(文库版主)',
            6 => '(超版)',
            7 => '(管理)',
            9 => '(超管)'
        );
        $out .= ' ' . $rights[$user['rights']];
        $out .= ($realtime > $user['lastdate'] + 300 ? '<span class="red"> [离线]</span>' : '<span class="green"> [在线]</span>');
        if (!empty($str))
            $out .= ' ' . $str;
        if ($status && !empty($user['status']))
            $out .= '<div class="status"><img src="../theme/' . $set_user['skin'] . '/images/label.png" alt="" align="middle" />&nbsp;' . $user['status'] . '</div>';
        if ($set_user['avatar'])
            $out .= '</td></tr></table>';
    }
    if ($text)
        $out .= '<div>' . $text . '</div>';
    if ($sub || $ip) {
        $out .= '<div class="sub">';
        if (!empty($sub))
            $out .= $sub;
        if ($ip) {
            $out .= '<div class="gray"><u>浏览器标识</u>:&nbsp;' . $user['browser'] . '<br />';
            $ip_s = ip_str($user['ip'] ?? '');
            if ($ip == 2 && $ip_s !== '')
                $out .= '<u>IP 地址</u>:&nbsp;<a href="../' . $admp . '/index.php?act=usr_search_ip&amp;ip=' . urlencode($ip_s) . '">' . $ip_s . '</a></div>';
            else
                $out .= '<u>IP 地址</u>:&nbsp;' . $ip_s . '</div>';
        }
        $out .= '</div>';
    }
    return $out;
}

function ip_hex($ip) {
    $bin = @inet_pton(trim($ip));
    if ($bin === false)
        return false;
    if (strlen($bin) == 4)
        $bin = str_repeat("\0", 10) . "\xff\xff" . $bin;
    return bin2hex($bin);
}

function ip_str($hex) {
    if (!preg_match('/^[0-9a-f]{32}$/', $hex))
        return '';
    $bin = hex2bin($hex);
    if (substr($bin, 0, 12) === str_repeat("\0", 10) . "\xff\xff")
        $bin = substr($bin, 12);
    return inet_ntop($bin);
}

function ip_range($s) {
    $s = trim($s);
    if (strpos($s, '-') !== false) {
        $p = explode('-', $s, 2);
        $a = ip_hex($p[0]);
        $b = ip_hex($p[1]);
        if ($a === false || $b === false)
            return false;
        return strcmp($a, $b) <= 0 ? array ($a, $b) : array ($b, $a);
    }
    if (strpos($s, '*') !== false) {
        $p = explode('.', $s);
        if (count($p) > 4)
            return false;
        $lo = $hi = array ();
        $wild = false;
        for ($i = 0; $i < 4; $i++) {
            $v = $p[$i] ?? '*';
            if ($v === '*') {
                $wild = true;
                $lo[] = 0;
                $hi[] = 255;
            }
            elseif (!$wild && ctype_digit($v) && $v <= 255) {
                $lo[] = $hi[] = (int) $v;
            }
            else {
                return false;
            }
        }
        return array (ip_hex(implode('.', $lo)), ip_hex(implode('.', $hi)));
    }
    if (strpos($s, '/') !== false) {
        $p = explode('/', $s, 2);
        $h = ip_hex($p[0]);
        if ($h === false || !ctype_digit($p[1]))
            return false;
        $len = (int) $p[1] + (strpos($p[0], ':') === false ? 96 : 0);
        if ($len > 128)
            return false;
        $bin = hex2bin($h);
        $lo = $hi = '';
        for ($i = 0; $i < 16; $i++) {
            $bits = max(0, min(8, $len - $i * 8));
            $mask = (0xff << (8 - $bits)) & 0xff;
            $lo .= chr(ord($bin[$i]) & $mask);
            $hi .= chr((ord($bin[$i]) & $mask) | (~$mask & 0xff));
        }
        return array (bin2hex($lo), bin2hex($hi));
    }
    $h = ip_hex($s);
    return $h === false ? false : array ($h, $h);
}

function ip_range_str($ip1, $ip2) {
    return $ip1 === $ip2 ? ip_str($ip1) : ip_str($ip1) . ' - ' . ip_str($ip2);
}

function antiflood() {
    global $set, $user_id, $datauser, $realtime;
    $default = array (
        'mode' => 2,
        'day' => 10,
        'night' => 30,
        'dayfrom' => 10,
        'dayto' => 22
    );
    $af = isset($set['antiflood']) ? unserialize($set['antiflood']) : $default;
    switch ($af['mode']) {
        case 1:
            $onltime = $realtime - 600;
            $adm = db_query("SELECT COUNT(*) FROM `users` WHERE `rights` > 0 AND `lastdate` > ?", array ($onltime))->fetchColumn();
            $limit = $adm > 0 ? $af['day'] : $af['night'];
            break;
        case 3:
            $limit = $af['day'];
            break;
        case 4:
            $limit = $af['night'];
            break;
        default:
            $c_time = date('G', $realtime);
            $limit = $c_time >= $af['dayfrom'] && $c_time < $af['dayto'] ? $af['day'] : $af['night'];
    }
    if ($datauser['rights'] > 0)
        $limit = 4;
    $flood = $datauser['lastpost'] + $limit - $realtime;
    if ($flood > 0)
        return $flood;
    else
        return false;
}

function forum_link($m) {
    global $home;
    if (!isset ($m[3])) {
        return '[url=' . $m[1] . ']' . $m[2] . '[/url]';
    }
    else {
        $p = parse_url($m[3]);
        if ('http://' . $p['host'] . $p['path'] . '?id=' == $home . '/forum/index.php?id=') {
            $thid = abs(intval(preg_replace('/(.*?)id=/si', '', $m[3])));
            $req = db_query("SELECT `text` FROM `forum` WHERE `id`= ? AND `type` = 't' AND `close` != '1'", array ($thid));
            if ($req->rowCount() > 0) {
                $res = $req->fetch();
                $name = strtr($res['text'], array('&quot;' => '', '&amp;' => '', '&lt;' => '', '&gt;' => '', '&#039;' => '', '[' => '', ']' => ''));
                if (mb_strlen($name) > 40)
                    $name = mb_substr($name, 0, 40) . '...';
                return '[url=' . $m[3] . ']' . $name . '[/url]';
            }
            else {
                return $m[3];
            }
        }
        else
            return $m[3];
    }
}

function provcat($catalog) {
    global $cms_ads, $headmod, $act, $home, $set_user, $copyright, $user_id, $movings;
    $cat1 = db_query("select * from `download` where type = 'cat' and id = ?", array ($catalog));
    $cat2 = $cat1->rowCount();
    $adrdir = $cat1->fetch();
    if (($cat2 == 0) || (!is_dir("$adrdir[adres]/$adrdir[name]"))) {
        echo '选择分类时出错<br/><a href="?">返回分类</a><br/>';
        require_once('../incfiles/end.php');
        exit;
    }
}

function deletcat($catalog) {
    $dir = opendir($catalog);
    while (($file = readdir($dir))) {
        if (is_file($catalog . "/" . $file)) {
            unlink($catalog . "/" . $file);
        } else if (is_dir($catalog . "/" . $file) && ($file != ".") && ($file != "..")) {
            deletcat($catalog . "/" . $file);
        }
    }
    closedir($dir);
    rmdir($catalog);
}

function csrf_token() {
    if (empty($_SESSION['token']))
        $_SESSION['token'] = bin2hex(random_bytes(16));
    return $_SESSION['token'];
}

function csrf_check() {
    return isset($_REQUEST['token']) && is_string($_REQUEST['token']) && !empty($_SESSION['token']) && hash_equals($_SESSION['token'], $_REQUEST['token']);
}

function download_name_ok($name, $ext) {
    static $allowed = array (
        'txt', 'pdf', 'doc', 'docx', 'rtf', 'djvu', 'xls', 'xlsx', 'ppt', 'pptx', 'epub', 'fb2',
        'jpg', 'jpeg', 'gif', 'png', 'bmp', 'webp',
        'zip', 'rar', '7z', 'tar', 'gz',
        '3gp', 'avi', 'flv', 'mpeg', 'mp4', 'mkv', 'webm',
        'mp3', 'amr', 'wav', 'mid', 'midi', 'mmf', 'imy', 'ogg', 'aac', 'm4a', 'flac',
        'jar', 'jad', 'sis', 'sisx', 'apk', 'thm', 'nth',
        'exe', 'msi'
    );
    return $name !== '' && $name[0] !== '.' && in_array($ext, $allowed, true);
}

function file_name_ok($name) {
    return preg_match('/^[\p{L}\p{N}.()+_-]+$/u', $name) === 1;
}

function to_utf8($str) {
    if (strncmp($str, "\xEF\xBB\xBF", 3) === 0)
        $str = substr($str, 3);
    elseif (strncmp($str, "\xFF\xFE", 2) === 0 || strncmp($str, "\xFE\xFF", 2) === 0)
        return mb_convert_encoding(substr($str, 2), 'UTF-8', $str[0] === "\xFF" ? 'UTF-16LE' : 'UTF-16BE');
    if (mb_check_encoding($str, 'UTF-8'))
        return $str;
    return mb_check_encoding($str, 'GB18030') ? mb_convert_encoding($str, 'UTF-8', 'GB18030') : false;
}

function zip_name_utf8($zip, $i) {
    $name = to_utf8($zip->getNameIndex($i, ZipArchive::FL_ENC_RAW));
    return $name === false ? $zip->getNameIndex($i) : $name;
}

function gallery_image($name, $suffix, $quality, $max = 0) {
    $im = @imagecreatefromstring(file_get_contents('foto/' . $name));
    if (!$im)
        return '图片已损坏<br/>';
    $width = imagesx($im);
    $height = imagesy($im);
    $ratio = $max ? min(1, $max / $width, $max / $height) : 1;
    $tn_width = (int) ceil(round($width * $ratio, 6));
    $tn_height = (int) ceil(round($height * $ratio, 6));
    $im1 = imagecreatetruecolor($tn_width, $tn_height);
    imagecopyresized($im1, $im, 0, 0, 0, 0, $tn_width, $tn_height, $width, $height);
    $format = format($name);
    $file = 'temp/' . $name . $suffix . '.' . ($format == 'jpeg' ? 'jpg' : $format);
    switch ($format) {
        case 'gif' :
            imagegif($im1, $file);
            break;
        case 'png' :
            imagepng($im1, $file);
            break;
        default :
            imagejpeg($im1, $file, $quality);
    }
    return "<img src='" . $file . "' alt=''/><br/>";
}

function lib_pages($text, $size) {
    $pages = array ();
    $len = mb_strlen($text);
    $pos = 0;
    do {
        $string = mb_substr($text, $pos, $size);
        $end = $pos + $size < $len ? mb_strrpos($string, "\n", intdiv($size, 2)) ?: mb_strrpos($string, " ", intdiv($size, 2)) : 0;
        $pages[$pos] = $end ? mb_substr($string, 0, $end) : $string;
        $pos += $end ? $end + 1 : $size;
    } while ($pos < $len);
    return $pages;
}

function format($name) {
    $f1 = strrpos($name, ".");
    if ($f1 === false)
        return '';
    return strtolower(substr($name, $f1 + 1));
}

?>