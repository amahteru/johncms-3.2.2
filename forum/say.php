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

defined('_IN_JOHNCMS') or die('Error: restricted access');

if (!$id || !$user_id || !empty($ban['1']) || !empty($ban['11'])) {
    header("Location: index.php");
    exit;
}

$flood = antiflood();
if ($flood){
    require_once ('../incfiles/head.php');
    echo display_error('您的发帖频率过快<br />请等待 ' . $flood . ' 秒', '<a href="?id=' . $id . '&amp;start=' . $start . '">返回</a>');
    require_once ('../incfiles/end.php');
    exit;
}

$headmod = 'forum,' . $id . ',1';
$agn1 = strtok($agn, ' ');
$type = db_query("SELECT * FROM `forum` WHERE `id` = ?", array ($id));
$type1 = $type->fetch();
$tip = $type1['type'] ?? null;

switch ($tip) {
    case "t" :
        if (($type1['edit'] == 1 || $type1['close'] == 1) && $rights < 7) {
            require_once ('../incfiles/head.php');
            echo '<div class="rmenu"><p>错误！<br />无法在已关闭的主题中回复<br /><a href="index.php?id=' . $id . '">返回</a></p></div>';
            require_once ('../incfiles/end.php');
            exit;
        }
        if (isset ($_POST['submit']) && !empty ($_POST['msg'])) {
            $msg = trim($_POST['msg']);
            $req = db_query("SELECT * FROM `forum` WHERE `user_id` = ? AND `type` = 'm' ORDER BY `time` DESC", array ($user_id));
            if ($req->rowCount() > 0) {
                $res = $req->fetch();
                if ($msg == $res['text']) {
                    require_once ('../incfiles/head.php');
                    echo '<div class="rmenu"><p>防刷屏提示！<br />请勿重复发送相同内容<br /><a href="?id=' . $id . '&amp;start=' . $start . '">返回</a></p></div>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
            }
            if (isset ($_SESSION['fsort_id']) && $_SESSION['fsort_id'] == $id) {
                unset ($_SESSION['fsort_id']);
                unset ($_SESSION['fsort_users']);
            }
            $msg = preg_replace_callback('~\\[url=(http://.+?)\\](.+?)\\[/url\\]|(http://(www.)?[0-9a-zA-Z\.-]+\.[0-9a-zA-Z]{2,6}[0-9a-zA-Z/\?\.\~&amp;_=/%-:#]*)~', 'forum_link', $msg);
            db_query("INSERT INTO `forum` SET
			`refid` = ?,
			`type` = 'm' ,
			`time` = ?,
			`user_id` = ?,
			`from` = ?,
			`ip` = ?,
			`soft` = ?,
			`text` = ?", array ($id, $realtime, $user_id, $login, $ipp, $agn1, $msg));
            $fadd = $db->lastInsertId();
            db_query("UPDATE `forum` SET  `time` = ? WHERE `id` = ?", array ($realtime, $id));
            db_query("UPDATE `users` SET `postforum`=?, `lastpost` = ? WHERE `id` = ?", array ($datauser['postforum'] + 1, $realtime, $user_id));
            $page = $set_forum['upfp'] ? 1 : ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'm' AND `refid` = ?" . ($rights >= 7 ? '' : " AND `close` != '1'"), array ($id))->fetchColumn() / $kmess);
            if (($_POST['addfiles'] ?? null) == 1)
                header("Location: index.php?id=$fadd&act=addfile");
            else
                header("Location: index.php?id=$id&page=$page");
        }
        else {
            require_once ("../incfiles/head.php");
            if ($datauser['postforum'] == 0) {
                if (!isset ($_GET['yes'])) {
                    include ("../pages/forum.txt");
                    echo "<a href='index.php?act=say&amp;id=" . $id . "&amp;yes'>同意</a>|<a href='index.php?id=" . $id . "'>不同意</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
            }
            echo '<div class="phdr">主题：<b>' . $type1['text'] . '</b></div>';
            if (isset ($_SESSION['fsort_id']) && $_SESSION['fsort_id'] == $id)
                echo '<div class="rmenu">发表回复后，按作者筛选帖子功能将自动关闭</div>';
            echo '<form action="index.php?act=say&amp;id=' . $id . '&amp;start=' . $start . '" method="post"><div class="gmenu">';
            echo '<b>内容：</b><br /><textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg"></textarea><br />';
            echo '<input type="checkbox" name="addfiles" value="1" /> 添加文件<br/>';
            echo '<input type="submit" name="submit" value="发送"/>';
            echo '</div></form>';
        }
        echo '<div class="phdr"><a href="../str/smile.php">表情</a></div>';
        echo '<p><a href="?id=' . $id . '&amp;start=' . $start . '">返回</a></p>';
        break;

    case "m" :
        $th = $type1['refid'];
        $th2 = db_query("SELECT * FROM `forum` WHERE `id` = ?", array ($th));
        $th1 = $th2->fetch();
        if ((!$th1 || $th1['edit'] == 1 || $th1['close'] == 1 || $type1['close'] == 1) && $rights < 7) {
            require_once ('../incfiles/head.php');
            echo '<div class="rmenu"><p>错误！<br />无法在已关闭的主题中回复<br /><a href="index.php?id=' . $id . '">返回</a></p></div>';
            require_once ('../incfiles/end.php');
            exit;
        }
        $vrp = $type1['time'] + $set_user['sdvig'] * 3600;
        $vr = date("Y-m-d H:i", $vrp);
        if (isset ($_POST['submit'])) {
            if (empty ($_POST['msg'])) {
                require_once ("../incfiles/head.php");
                echo "您未输入内容！<br/><a href='index.php?act=say&amp;id=" . $id . "'>重试</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            $msg = trim($_POST['msg']);
            $to = $type1['from'];
            if (!empty ($_POST['citata'])) {
                $citata = trim($_POST['citata']);
                $citata = preg_replace('#\[c\](.*?)\[/c\]#si', '', $citata);
                $citata = mb_substr($citata, 0, 200);
                $tp = date("Y-m-d H:i", $type1['time']);
                $msg = '[c]' . $to . ' (' . $tp . ")\r\n" . $citata . '[/c]' . $msg;
            }
            elseif (isset ($_POST['txt'])) {
                $txt = intval($_POST['txt']);
                switch ($txt) {
                    case 2 :
                        $repl = $type1['from'] . '，很乐意回复你，';
                        break;
                    case 3 :
                        $repl = $type1['from'] . '，针对你的帖子（[url=' . $home . '/forum/index.php?act=post&id=' . $type1['id'] . ']' . $vr . '[/url]）回复如下：';
                        break;
                    case 4 :
                        $repl = $type1['from'] . '，快闪开，你个坏家伙！小心我收拾你！';
                        break;
                    default :
                        $repl = $type1['from'] . ', ';
                }
                $msg = $repl . ' ' . $msg;
            }
            $msg = preg_replace_callback('~\\[url=(http://.+?)\\](.+?)\\[/url\\]|(http://(www.)?[0-9a-zA-Z\.-]+\.[0-9a-zA-Z]{2,6}[0-9a-zA-Z/\?\.\~&amp;_=/%-:#]*)~', 'forum_link', $msg);
            $req = db_query("SELECT * FROM `forum` WHERE `user_id` = ? AND `type` = 'm' ORDER BY `time` DESC", array ($user_id));
            if ($req->rowCount() > 0) {
                $res = $req->fetch();
                if ($msg == $res['text']) {
                    require_once ('../incfiles/head.php');
                    echo '<div class="rmenu"><p>防刷屏提示！<br />请勿重复发送相同内容<br /><a href="?id=' . $th . '&amp;start=' . $start . '">返回</a></p></div>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
            }
            if (isset ($_SESSION['fsort_id']) && $_SESSION['fsort_id'] == $th) {
                unset ($_SESSION['fsort_id']);
                unset ($_SESSION['fsort_users']);
            }
            db_query("INSERT INTO `forum` SET
			`refid` = ?,
			`type` = 'm',
			`time` = ?,
			`user_id` = ?,
			`from` = ?,
			`ip` = ?,
			`soft` = ?,
			`text` = ?", array ($th, $realtime, $user_id, $login, $ipp, $agn1, $msg));
            $fadd = $db->lastInsertId();
            db_query("UPDATE `forum` SET `time` = ? WHERE `id` = ?", array ($realtime, $th));
            db_query("UPDATE `users` SET `postforum`=?, `lastpost` = ? WHERE `id` = ?", array ($datauser['postforum'] + 1, $realtime, $user_id));
            $page = $set_forum['upfp'] ? 1 : ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'm' AND `refid` = ?" . ($rights >= 7 ? '' : " AND `close` != '1'"), array ($th))->fetchColumn() / $kmess);
            $addfiles = intval($_POST['addfiles'] ?? 0);
            if ($addfiles == 1) {
                header("Location: index.php?id=$fadd&act=addfile");
            }
            else {
                header("Location: index.php?id=$th&page=$page");
            }
        }
        else {
            require_once ("../incfiles/head.php");
            $qt = " $type1[text]";
            if (($datauser['postforum'] == "" || $datauser['postforum'] == 0)) {
                if (!isset ($_GET['yes'])) {
                    include ("../pages/forum.txt");

                    echo "<a href='?act=say&amp;id=" . $id . "&amp;yes&amp;cyt'>同意</a>|<a href='?id=" . $type1['refid'] . "'>不同意</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
            }
            echo '<div class="phdr">主题：<b>' . $th1['text'] . '</b></div>';
            if (isset ($_SESSION['fsort_id']) && $_SESSION['fsort_id'] == $th)
                echo '<div class="rmenu">发表回复后，按作者筛选帖子功能将自动关闭</div>';
            $qt = str_replace("<br/>", "\r\n", $qt);
            $qt = trim(preg_replace('#\[c\](.*?)\[/c\]#si', '', $qt));
            $qt = checkout($qt, 0, 2);
            echo '<form action="?act=say&amp;id=' . $id . '&amp;start=' . $start . '&amp;cyt" method="post" enctype="multipart/form-data">';
            if (isset ($_GET['cyt'])) {
                echo '<div class="menu"><b>作者：</b>' . $type1['from'] . '</div>';
                echo '<div class="menu"><b>引用：</b><br/><textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="citata">' . $qt . '</textarea>';
                echo '<br /><small>最多允许 200 个字符。<br />超出部分将被自动截断。</small></div>';
            }
            else {
                echo '<div class="menu"><b>回复对象：</b>' . $type1['from'] . '</div>';
                echo '<div class="menu">选择回复开头语：<br />';
                echo '<input type="radio" value="1" checked="checked" name="txt" />&nbsp;' . $type1['from'] . ',<br />';
                echo '<input type="radio" value="2" name="txt" />&nbsp;' . $type1['from'] . '，很乐意回复你，<br />';
                echo '<input type="radio" value="3" name="txt" />&nbsp;' . $type1['from'] . '，针对你的帖子（<a href="index.php?act=post&amp;id=' . $type1['id'] . '">' . $vr . '</a>）回复如下：<br />';
                echo '<input type="radio" value="4" name="txt" />&nbsp;' . $type1['from'] . '，快闪开，你个坏家伙！小心我收拾你！<br />';
                echo '<small>所选文本将插入到您下方输入的内容之前。</small>';
                echo '</div>';
            }
            echo '<div class="gmenu"><b>内容：</b><br/><textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg"></textarea><br/>';
            echo '<input type="checkbox" name="addfiles" value="1" /> 添加文件<br/>';
            echo '<input type="submit" name="submit" value="发送"/></div></form>';
        }
        echo '<div class="phdr"><a href="../str/smile.php">表情</a></div>';
        echo '<p><a href="?id=' . $type1['refid'] . '&amp;start=' . $start . '">返回</a></p>';
        break;

    default :
        require_once ("../incfiles/head.php");
        echo "错误：主题已删除或不存在！<br/>&#187;<a href='?'>返回论坛</a><br/>";
        break;
}

?>