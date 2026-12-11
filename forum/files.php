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

$headmod = 'forumfiles';
require_once ('../incfiles/head.php');

$types = array(1 => 'Windows 应用', 2 => 'Java 应用', 3 => 'SIS 应用', 4 => '文本文件', 5 => '图片', 6 => '压缩包', 7 => '视频', 8 => 'MP3', 9 =>
'其他');
$new = $realtime - 86400;

$c = abs(intval($_GET['c'] ?? 0));
$s = abs(intval($_GET['s'] ?? 0));
$t = abs(intval($_GET['t'] ?? 0));
$do
    = isset ($_GET['do']) && intval($_GET['do']) > 0 && intval($_GET['do']) < 10 ? intval($_GET['do']) : 0;
if ($c) {
    $id = $c;
    $type = 'f';
    $lnk = '&amp;c=' . $c;
    $sql = " AND `cat` = '" . $c . "'";
    $caption = '<b>分区文件</b>：';
    $input = '<input type="hidden" name="c" value="' . $c . '"/>';
}
elseif ($s) {
    $id = $s;
    $type = 'r';
    $lnk = '&amp;s=' . $s;
    $sql = " AND `subcat` = '" . $s . "'";
    $caption = '<b>子分区文件</b>：';
    $input = '<input type="hidden" name="s" value="' . $s . '"/>';
}
elseif ($t) {
    $id = $t;
    $type = 't';
    $lnk = '&amp;t=' . $t;
    $sql = " AND `topic` = '" . $t . "'";
    $caption = '<b>主题文件</b>：';
    $input = '<input type="hidden" name="t" value="' . $t . '"/>';
}
else {
    $id = false;
    $sql = '';
    $lnk = '';
    $caption = '<b>全论坛文件</b>';
    $input = '';
}
if ($c || $s || $t) {
    $req = db_query("SELECT `text` FROM `forum` WHERE `id` = ? AND `type` = ?" . ($rights >= 7 ? '' : " AND `close` != '1'") . " LIMIT 1", array ($id, $type));
    if ($req->rowCount() > 0) {
        $res = $req->fetch();
        $caption .= $res['text'];
    }
    else {
        echo '<div class="rmenu"><p><b>错误！</b><br />分类不存在<br /><a href="index.php">返回论坛</a></p></div>';
        require_once ('../incfiles/end.php');
        exit;
    }
}

if ($do
        || isset ($_GET['new'])) {
        $total = db_query("SELECT COUNT(*) FROM `cms_forum_files` WHERE " . (isset ($_GET['new']) ? " `time` > '$new'" : " `filetype` = '$do'") . ($rights >= 7 ? '' : " AND `del` != '1'") . $sql)->fetchColumn();
    if ($total > 0) {
        echo '<div class="phdr">' . $caption . (isset ($_GET['new']) ? '<br />最近 24 小时内的新文件' : '') . ($do
            ? '<br />' . $types[$do
                ] : '' ) . '</div>';
        $req = db_query("SELECT `cms_forum_files`.*, `forum`.`from`, `forum`.`text`, `topicname`.`text` AS `topicname`
		FROM `cms_forum_files`
		LEFT JOIN `forum` ON `cms_forum_files`.`post` = `forum`.`id`
		LEFT JOIN `forum` AS `topicname` ON `cms_forum_files`.`topic` = `topicname`.`id`
		WHERE " . (isset ($_GET['new']) ? " `cms_forum_files`.`time` > '$new'" : " `filetype` = '$do'") . ($rights >= 7 ? '' : " AND `del` != '1'") . $sql . " ORDER BY `time` DESC LIMIT " . $start . "," . $kmess);
        $i = 0;
        while ($res = $req->fetch()) {
            $fls = filesize('./files/' . $res['filename']);
            $fls = round($fls / 1024, 0);
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo ($res['del'] ? '<img src="../images/del.png" width="16" height="16" class="left" />' : '') . '<img src="images/' . $res['filetype'] . '.png" width="16" height="16" class="left" />&nbsp;<a href="index.php?act=file&amp;id=' .
            $res['id'] . '">' . htmlspecialchars($res['filename'], ENT_QUOTES, 'UTF-8') . '</a>&nbsp;[' . $res['dlcount'] . '] <font color="#999999">' . $fls . ' KB</font>';
            echo '<div class="sub">';
            $uz = db_query("SELECT `id`, 'from', `sex`, `rights`, `lastdate`, `dayb`, `status`, `datereg` FROM `users` WHERE `name`=? LIMIT 1", array ($res['from']));
            $mass1 = $uz->fetch();
            if (!empty($mass1['id']))
                echo '<img src="../theme/' . $set_user['skin'] . '/images/' . ($mass1['sex'] == 'm' ? 'm' : 'w') . '.png" alt="" width="16" height="16" align="middle" />&nbsp;';
            else
                echo '<img src="../images/del.png" width="10" height="10" />&nbsp;';
            if ($user_id && !empty($mass1['id']) && $user_id != $mass1['id']) {
                echo '<a href="../str/anketa.php?id=' . $mass1['id'] . '&amp;fid=' . $res['id'] . '"><b>' . $res['from'] . '</b></a> ';
            }
            else {
                echo '<b>' . $res['from'] . '</b>';
            }
            $vrp = $res['time'] + $set_user['sdvig'] * 3600;
            $vr = date("Y-m-d H:i", $vrp);
            switch ($mass1['rights'] ?? 0) {
                case 7 :
                    echo ' [管理] ';
                    break;
                case 6 :
                    echo ' [超版] ';
                    break;
                case 5 :
                case 4 :
                case 3 :
                case 2 :
                    echo ' [版主] ';
                    break;
                case 1 :
                    echo ' [执法] ';
                    break;
            }
            $ontime = $mass1['lastdate'] ?? 0;
            $ontime2 = $ontime + 300;
            if ($realtime > $ontime2) {
                echo '<font color="#FF0000"> [离线]</font>';
            }
            else {
                echo '<font color="#00AA00"> [在线]</font>';
            }
            echo ' <font color="#999999">(' . $vr . ')</font><br/>';
            $text = mb_substr($res['text'], 0, 200);
            $text = htmlentities($text, ENT_QUOTES, 'UTF-8');
            $text = preg_replace('#\[c\](.*?)\[/c\]#si', '', $text);
            $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">=" : "<=") . " ?", array ($res['topic'], $res['post']))->fetchColumn() / $kmess);
            echo '<b><a href="index.php?id=' . $res['topic'] . '&amp;page=' . $page . '">' . $res['topicname'] . '</a></b><br />' . $text . '</div></div>';
            ++$i;
        }
        echo '<div class="phdr">共计：' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=files&amp;' . (isset ($_GET['new']) ? 'new' : 'do=' . $do
                ) . $lnk . '&amp;', $start, $total, $kmess ) . '</p>';
            echo '<p><form action="index.php" method="get"><input type="hidden" name="act" value="files"/><input type="hidden" name="do" value="' . $do
                . '"/>' . $input . '<input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
        }
    }
    else {
        echo '<div class="list1">暂无附件</div>';
    }
}
else {
    $countnew = db_query("SELECT COUNT(*) FROM `cms_forum_files` WHERE `time` > ?" . ($rights >= 7 ? '' : " AND `del` != '1'") . $sql, array ($new))->fetchColumn();
    echo '<p>' . ($countnew > 0 ? '<a href="index.php?act=files&amp;new' . $lnk . '">新文件（' . $countnew . '）</a>' : '暂无新文件') . '</p>';
    echo '<div class="phdr">' . $caption . '</div>';
    $link = array();
    $total = 0;
    for ($i = 1; $i < 10; $i++) {
        $count = db_query("SELECT COUNT(*) FROM `cms_forum_files` WHERE `filetype` = ?" . ($rights >= 7 ? '' : " AND `del` != '1'") . $sql, array ($i))->fetchColumn();
        if ($count > 0) {
            $link[] = '<img src="images/' . $i . '.png" width="16" height="16" class="left" />&nbsp;<a href="index.php?act=files&amp;do=' . $i . $lnk . '">' . $types[$i] . '</a>&nbsp;(' . $count . ')';
            $total = $total + $count;
        }
    }
    foreach ($link as $var) {
        echo (($i % 2) ? '<div class="list2">' : '<div class="list1">') . $var . '</div>';
        ++$i;
    }
    echo '<div class="phdr">文件总数：' . $total . '</div>';
}
echo '<p>' . (($do
    || isset ($_GET['new'])) ? '<a href="index.php?act=files' . $lnk . '">返回分类列表</a><br />' : '' ) . '<a href="index.php' . ($id ? '?id=' . $id : '') . '">论坛</a></p>';

require_once ('../incfiles/end.php');

?>