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
if ($flood) {
    require_once('../incfiles/head.php');
    echo display_error('您的发帖频率过快<br />请等待 ' . $flood . ' 秒', '<a href="?id=' . $id . '&amp;start=' . $start . '">返回</a>');
    require_once('../incfiles/end.php');
    exit;
}

$type = db_query("SELECT * FROM `forum` WHERE `id` = ?", array ($id));
$type1 = $type->fetch();
$tip = $type1['type'];
if ($tip != "r") {
    require_once("../incfiles/head.php");
    echo "错误！<br/><a href='?'>返回论坛</a><br/>";
    require_once("../incfiles/end.php");
    exit;
}
if (isset($_POST['submit'])) {
    $error = false;
    $th = isset($_POST['th']) ? trim($_POST['th']) : '';
    $msg = isset($_POST['msg']) ? trim($_POST['msg']) : '';
    if (empty($th))
        $error = '<div>您未输入主题标题</div>';
    if (mb_strlen($th) < 2)
        $error = '主题标题过短';
    if (empty($msg))
        $error .= '<div>您未输入帖子内容</div>';
    if (!$error) {
        $th = check(mb_substr($th, 0, 100));
        $msg = preg_replace_callback('~\\[url=(http://.+?)\\](.+?)\\[/url\\]|(http://(www.)?[0-9a-zA-Z\.-]+\.[0-9a-zA-Z]{2,6}[0-9a-zA-Z/\?\.\~&amp;_=/%-:#]*)~', 'forum_link', $msg);
        if (db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 't' AND `refid` = ? AND `text` = ?", array ($id, $th))->fetchColumn() > 0)
            $error = '该板块中已存在同名主题';
        $req = db_query("SELECT * FROM `forum` WHERE `user_id` = ? AND `type` = 'm' ORDER BY `time` DESC", array ($user_id));
        if ($req->rowCount() > 0) {
            $res = $req->fetch();
            if ($msg == $res['text'])
                $error = '请勿重复发送相同内容';
        }
    }
    if (!$error) {
        db_query("INSERT INTO `forum` SET
        `refid` = ?,
        `type` = 't',
        `time` = ?,
        `user_id` = ?,
        `from` = ?,
        `text` = ?", array ($id, $realtime, $user_id, $login, $th));
        $rid = $db->lastInsertId();
        db_query("INSERT INTO `forum` SET
        `refid` = ?,
        `type` = 'm',
        `time` = ?,
        `user_id` = ?,
        `from` = ?,
        `ip` = ?,
        `soft` = ?,
        `text` = ?", array ($rid, $realtime, $user_id, $login, $ipp, $agn, $msg));
        $postid = $db->lastInsertId();
        $fpst = $datauser['postforum'] + 1;
        db_query("UPDATE `users` SET  `postforum` = ?, `lastpost` = ? WHERE `id` = ?", array ($fpst, $realtime, $user_id));
        db_query("INSERT INTO `cms_forum_rdm` SET  `topic_id`=?, `user_id`=?, `time`=?", array ($rid, $user_id, $realtime));
        if (($_POST['addfiles'] ?? null) == 1)
            header("Location: index.php?id=$postid&act=addfile");
        else
            header("Location: index.php?id=$rid");
    } else {
        require_once('../incfiles/head.php');
        echo '<div class="rmenu"><p>错误！<br />' . $error . '<br /><a href="index.php?act=nt&amp;id=' . $id . '">重试</a></p></div>';
        require_once('../incfiles/end.php');
        exit;
    }
} else {
    require_once('../incfiles/head.php');
    if ($datauser['postforum'] == 0) {
        if (!isset($_GET['yes'])) {
            include('../pages/forum.txt');
            echo "<a href='index.php?act=nt&amp;id=" . $id . "&amp;yes'>同意</a> | <a href='index.php?id=" . $id . "'>不同意</a><br/>";
            require_once('../incfiles/end.php');
            exit;
        }
    }
    echo '<div class="phdr">发表新主题</div><div class="menu">板块：' . $type1['text'] . '</div>';
    echo '<form action="index.php?act=nt&amp;id=' . $id . '" method="post">';
    echo '<div class="gmenu"><p>标题（最多 100 字）：<br/><input type="text" size="20" maxlength="100" name="th"/><br/>';
    echo '内容：<br/><textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg"></textarea><br />';
    echo '<input type="checkbox" name="addfiles" value="1" /> 添加文件';
    echo '</p><p><input type="submit" name="submit" value="发送"/></p></div></form>';
    echo '<div class="phdr"><a href="../str/smile.php">表情</a></div>';
    echo '<p><a href="?id=' . $id . '">返回</a></p>';
}

?>