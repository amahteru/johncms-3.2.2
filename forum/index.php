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

define('_IN_JOHNCMS', 1);
require_once('../incfiles/core.php');

$set_forum = $user_id && $datauser['set_forum'] ? unserialize($datauser['set_forum']) : array ();
if (!$set_forum)
    $set_forum = array (
        'farea' => 0,
        'upfp' => 0,
        'farea_w' => 20,
        'farea_h' => 4,
        'postclip' => 1,
        'postcut' => 2
    );

$ext_win = array (
    'exe',
    'msi'
);
$ext_java = array (
    'jar',
    'jad'
);
$ext_sis = array (
    'sis',
    'sisx'
);
$ext_doc = array (
    'txt',
    'pdf',
    'doc',
    'rtf',
    'djvu',
    'xls'
);
$ext_pic = array (
    'jpg',
    'jpeg',
    'gif',
    'png',
    'bmp',
    'wmf'
);
$ext_zip = array (
    'zip',
    'rar',
    '7z',
    'tar',
    'gz'
);
$ext_video = array (
    '3gp',
    'avi',
    'flv',
    'mpeg',
    'mp4'
);
$ext_audio = array (
    'mp3',
    'amr'
);
$ext_other = array ();

$error = '';
if (!$set['mod_forum'] && $rights < 7)
    $error = '论坛已关闭';
elseif ($set['mod_forum'] == 1 && !$user_id)
    $error = '论坛仅对<a href="../login.php">已登录</a>用户开放';
if ($error) {
    require_once('../incfiles/head.php');
    echo '<div class="rmenu"><p>' . $error . '</p></div>';
    require_once('../incfiles/end.php');
    exit;
}

$headmod = $id ? 'forum,' . $id : 'forum';

if (empty($id)) {
    $textl = '论坛';
} else {
    $req = db_query("SELECT `f`.`text` FROM `forum` AS `f` LEFT JOIN `forum` AS `t` ON `t`.`id` = `f`.`refid` AND `t`.`type` = 't' WHERE `f`.`id` = ?" . ($rights >= 7 ? "" : " AND `f`.`close` != '1' AND NOT (`t`.`close` <=> 1)") . " LIMIT 1", array ($id));
    $res = $req->fetch() ?: array ('text' => '论坛');
    $title = html_entity_decode($res['text'], ENT_QUOTES, 'UTF-8');
    $hdr = checkout(mb_substr($title, 0, 30));
    $textl = mb_strlen($title) > 30 ? $hdr . '...' : $hdr;
}

$array = array (
    'new',
    'who',
    'addfile',
    'file',
    'users',
    'moders',
    'addvote',
    'editvote',
    'delvote',
    'vote',
    'per',
    'ren',
    'deltema',
    'vip',
    'close',
    'editpost',
    'nt',
    'tema',
    'loadtem',
    'say',
    'post',
    'read',
    'faq',
    'massdel',
    'files',
    'filter',
    'restore'
);
if (in_array($act, $array) && file_exists($act . '.php')) {
    require_once($act . '.php');
} else {
    require_once('../incfiles/head.php');
    if (!$set['mod_forum'])
        echo '<p><font color="#FF0000"><b>论坛已关闭！</b></font></p>';
    if (!$user_id) {
        if (isset($_GET['newup']))
            $_SESSION['uppost'] = 1;
        if (isset($_GET['newdown']))
            $_SESSION['uppost'] = 0;
    }
    if ($id) {
        $type = db_query("SELECT * FROM `forum` WHERE `id`= ? LIMIT 1", array ($id));
        $type1 = $type->fetch();
        $tip = $type1['type'] ?? null;
        switch ($tip) {
            case 'f':
                forum_new(1);
                echo '<div class="phdr">';
                echo '<a href="index.php">论坛</a> &gt;&gt; <b>' . $type1['text'] . '</b>';
                echo '</div>';
                $req = db_query("SELECT `id`, `text`, `soft` FROM `forum` WHERE `type`='r' AND `refid`=? ORDER BY `realid`", array ($id));
                $total = $req->rowCount();
                $i = 0;
                while ($res = $req->fetch()) {
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                    $coltem = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 't' AND `refid` = ?" . ($rights >= 7 ? "" : " AND `close` != '1'"), array ($res['id']))->fetchColumn();
                    echo '<a href="?id=' . $res['id'] . '">' . $res['text'] . '</a>';
                    if ($coltem)
                        echo " [$coltem]";
                    if (!empty($res['soft']))
                        echo '<div class="sub"><span class="gray">' . $res['soft'] . '</span></div>';
                    echo '</div>';
                    ++$i;
                }
                echo '<div class="phdr">共计：' . $total . '</div>';
                unset($_SESSION['fsort_id']);
                unset($_SESSION['fsort_users']);
                break;

            case 'r':
                forum_new(1);
                $qz = db_query("SELECT COUNT(*) FROM `forum` WHERE `type`='t' AND `refid`=?" . ($rights >= 7 ? '' : " AND `close`!='1'"), array ($id));
                $coltem = $qz->fetchColumn();
                $forum = db_query("SELECT * FROM `forum` WHERE `type`='f' AND `id`=?", array ($type1['refid']));
                $forum1 = $forum->fetch();
                echo '<div class="phdr">';
                echo '<a href="index.php">论坛</a> &gt;&gt; <a href="index.php?id=' . $type1['refid'] . '">' . $forum1['text'] . '</a> &gt;&gt; <b>' . $type1['text'] . '</b>';
                echo '</div>';
                if ($user_id && empty($ban['1']) && empty($ban['11'])) {
                    echo '<div class="gmenu"><form action="index.php?act=nt&amp;id=' . $id . '" method="post"><input type="submit" value="发表新主题" /></form></div>';
                }
                $q1 = db_query("SELECT * FROM `forum` WHERE `type`='t'" . ($rights >= 7 ? '' : " AND `close`!='1'") . " AND `refid`=? ORDER BY `vip` DESC, `time` DESC LIMIT " . $start . ", " . $kmess, array ($id));
                $i = 0;
                while ($mass = $q1->fetch()) {
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                    $nikuser = db_query("SELECT `from` FROM `forum` WHERE `type` = 'm' AND `close` != '1' AND `refid` = ? ORDER BY `time` DESC LIMIT 1", array ($mass['id']));
                    $nam = $nikuser->fetch();
                    $colmes = db_query("SELECT COUNT(*) FROM `forum` WHERE `type`='m' AND `refid`=?" . ($rights >= 7 ? '' : " AND `close` != '1'"), array ($mass['id']));
                    $colmes1 = $colmes->fetchColumn();
                    $cpg = ceil($colmes1 / $kmess);
                    if ($mass['vip'] == 1) {
                        echo '<img src="../theme/' . $set_user['skin'] . '/images/pt.gif" alt=""/>';
                    } elseif ($mass['edit'] == 1) {
                        echo '<img src="../theme/' . $set_user['skin'] . '/images/tz.gif" alt=""/>';
                    } elseif ($mass['close'] == 1) {
                        echo '<img src="../theme/' . $set_user['skin'] . '/images/dl.gif" alt=""/>';
                    } else {
                        $np = db_query("SELECT COUNT(*) FROM `cms_forum_rdm` WHERE `time` > ? AND `topic_id` = ? AND `user_id`=?", array ($mass['time'], $mass['id'], $user_id))->fetchColumn();
                        echo '<img src="../theme/' . $set_user['skin'] . '/images/' . ($np ? 'op' : 'np') . '.gif" alt=""/>';
                    }
                    if ($mass['realid'] == 1)
                        echo '&nbsp;<img src="../images/rate.gif" alt=""/>';
                    echo '&nbsp;<a href="index.php?id=' . $mass['id'] . '">' . $mass['text'] . '</a> [' . $colmes1 . ']';
                    if ($cpg > 1) {
                        echo "<a href='index.php?id=$mass[id]&amp;page=$cpg'>&nbsp;&gt;&gt;</a>";
                    }
                    echo '<div class="sub">';
                    echo $mass['from'];
                    if (!empty($nam['from'])) {
                        echo '&nbsp;/&nbsp;' . $nam['from'];
                    }
                    $vrp = $mass['time'] + $set_user['sdvig'] * 3600;
                    echo ' <font color="#777777">' . date("Y-m-d H:i", $vrp) . "</font></div></div>";
                    ++$i;
                }
                echo '<div class="phdr">共计：' . $coltem . '</div>';
                if ($coltem > $kmess) {
                    echo '<p>' . pagenav('index.php?id=' . $id . '&amp;', $start, $coltem, $kmess) . '</p>';
                    echo '<p><form action="index.php" method="get"><input type="hidden" name="id" value="' . $id . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
                }
                unset($_SESSION['fsort_id']);
                unset($_SESSION['fsort_users']);
                break;

            case 't':
                $filter = isset($_SESSION['fsort_id']) && $_SESSION['fsort_id'] == $id ? 1 : 0;
                $sql = '';
                if ($filter && !empty($_SESSION['fsort_users'])) {
                    $sw = 0;
                    $sql = ' AND (';
                    $fsort_users = unserialize($_SESSION['fsort_users']);
                    foreach ($fsort_users as $val) {
                        if ($sw)
                            $sql .= ' OR ';
                        $sortid = intval($val);
                        $sql .= "`forum`.`user_id` = '$sortid'";
                        $sw = 1;
                    }
                    $sql .= ')';
                }
                if ($user_id && !$filter) {
                    $req = db_query("SELECT * FROM `cms_forum_rdm` WHERE `topic_id` = ? AND `user_id` = ? LIMIT 1", array ($id, $user_id));
                    if ($req->rowCount() > 0) {
                        $res = $req->fetch();
                        if ($type1['time'] > $res['time'])
                            db_query("UPDATE `cms_forum_rdm` SET `time` = ? WHERE `topic_id`=? AND `user_id` = ?", array ($realtime, $id, $user_id));
                    } else {
                        db_query("INSERT INTO `cms_forum_rdm` SET  `topic_id` = ?, `user_id` = ?, `time` = ?", array ($id, $user_id, $realtime));
                    }
                }
                forum_new(1);
                if ($rights < 7 && $type1['close'] == 1) {
                    echo '<div class="rmenu"><p>主题已删除！<br/><a href="?id=' . $type1['refid'] . '">返回板块</a></p></div>';
                    require_once("../incfiles/end.php");
                    exit;
                }
                $colmes = db_query("SELECT COUNT(*) FROM `forum` WHERE `type`='m'" . $sql . " AND `refid`=?" . ($rights >= 7 ? '' : " AND `close` != '1'"), array ($id))->fetchColumn();
                $razd = db_query("SELECT `id`, `refid`, `text` FROM `forum` WHERE `id` = ? LIMIT 1", array ($type1['refid']))->fetch();
                $frm = db_query("SELECT `id`, `text` FROM `forum` WHERE `id` = ? LIMIT 1", array ($razd['refid']))->fetch();
                echo '<div class="phdr"><a href="index.php">论坛</a> &gt;&gt; <a href="index.php?id=' . $frm['id'] . '">' . $frm['text'] . '</a> &gt;&gt; <a href="index.php?id=' . $razd['id'] . '">' . $razd['text'] . '</a></div>';
                echo '<div class="phdr"><a name="up" id="up"></a><a href="#down"><img src="../theme/' . $set_user['skin'] . '/images/down.png" alt="向下" width="20" height="10" border="0"/></a>&nbsp;&nbsp;<b>' . $type1['text'] .
                    '</b></div>';
                if ($type1['close'])
                    echo '<div class="rmenu">主题删除者：<b>' . $type1['close_who'] . '</b></div>';
                elseif (!empty($type1['close_who']) && $rights >= 7)
                    echo '<div class="gmenu"><small>主题恢复者：<b>' . $type1['close_who'] . '</b></small></div>';
                if ($type1['edit'])
                    echo '<div class="rmenu">主题已关闭</div>';
                $topic_vote = $type1['realid'] ? db_query("SELECT `name`, `time`, `count` FROM `forum_vote` WHERE `type`='1' AND `topic`=? LIMIT 1", array ($id))->fetch() : false;
                if ($topic_vote) {
                    $clip_forum = isset($_GET['clip']) ? '&amp;clip' : '';
                    $vote_user = db_query("SELECT COUNT(*) FROM `forum_vote_us` WHERE `user`=? AND `topic`=?", array ($user_id, $id))->fetchColumn();
                    echo '<div  class="gmenu"><b>' . checkout($topic_vote['name']) . '</b><br />';
                    $vote_result = db_query("SELECT `id`, `name`, `count` FROM `forum_vote` WHERE `type`='2' AND `topic`=? ORDER BY `id` ASC", array ($id));
                    if (!isset($_GET['vote_result']) && $user_id && $vote_user == 0) {
                        echo '<form action="index.php?act=vote&amp;id=' . $id . '" method="post">';
                        while ($vote = $vote_result->fetch()) {
                            echo '<input type="radio" value="' . $vote['id'] . '" name="vote"/> ' . checkout($vote['name']) . '<br />';
                        }
                        echo '<p><input type="submit" name="submit" value="投票"/><br /><a href="index.php?id=' . $id . '&amp;start=' . $start . '&amp;vote_result' . $clip_forum .
                            '">查看结果</a></p></form></div>';
                    } else {
                        echo '<small>';
                        while ($vote = $vote_result->fetch()) {
                            $count_vote = $topic_vote['count'] ? round(100 / $topic_vote['count'] * $vote['count']) : 0;
                            echo checkout($vote['name']) . ' [' . $vote['count'] . ']<br />';
                            echo '<img src="vote_img.php?img=' . $count_vote . '" alt="比例：' . $count_vote . '%" /><br />';
                        }
                        echo '</small></div><div class="bmenu">总票数：';
                        if (($datauser['rights'] ?? null) > 6)
                            echo '<a href="index.php?act=users&amp;id=' . $id . '">' . $topic_vote['count'] . '</a>';
                        else
                            echo $topic_vote['count'];
                        echo '</div>';
                        if ($user_id && $vote_user == 0)
                            echo '<div class="bmenu"><a href="index.php?id=' . $id . '&amp;start=' . $start . $clip_forum . '">投票</a></div>';
                    }
                }
                if (($set_forum['postclip'] == 2 && ($set_forum['upfp'] ? $start < (ceil($colmes - $kmess)) : $start > 0)) || isset($_GET['clip'])) {
                    $postreq = db_query("SELECT `forum`.*, `users`.`sex`, `users`.`rights`, `users`.`lastdate`, `users`.`status`, `users`.`datereg`
                    FROM `forum` LEFT JOIN `users` ON `forum`.`user_id` = `users`.`id`
                    WHERE `forum`.`type` = 'm' AND `forum`.`refid` = ?" . ($rights >= 7 ? "" : " AND `forum`.`close` != '1'") . " ORDER BY `forum`.`id` LIMIT 1", array ($id));
                    $postres = $postreq->fetch();
                    if ($postres) {
                        echo '<div class="clip">';
                        if ($postres['sex'])
                            echo '<img src="../theme/' . $set_user['skin'] . '/images/' . ($postres['sex'] == 'm' ? 'm' : 'w') . ($postres['datereg'] > $realtime - 86400 ? '_new' : '') . '.png" width="16" height="16" align="middle" />&nbsp;';
                        else
                            echo '<img src="../images/del.png" width="10" height="10" />&nbsp;';
                        if ($user_id && $user_id != $postres['user_id']) {
                            echo '<a href="../str/anketa.php?id=' . $postres['user_id'] . '&amp;fid=' . $postres['id'] . '"><b>' . $postres['from'] . '</b></a> ';
                            echo '<a href="index.php?act=say&amp;id=' . $postres['id'] . '&amp;start=' . $start . '"> [回]</a> <a href="index.php?act=say&amp;id=' . $postres['id'] . '&amp;start=' . $start . '&amp;cyt"> [引]</a> ';
                        } else {
                            echo '<b>' . $postres['from'] . '</b> ';
                        }
                        $user_rights = array (
                            1 => '[执法]',
                            3 => '[论坛版主]',
                            6 => '[超版]',
                            7 => '[管理]',
                            9 => '[超管]'
                        );
                        echo $user_rights[$postres['rights'] ?? 0] ?? '';
                        echo ($realtime > $postres['lastdate'] + 300 ? '<span class="red"> [离线]</span>' : '<span class="green"> [在线]</span>');
                        echo ' <span class="gray">(' . date("Y-m-d H:i", $postres['time'] + $set_user['sdvig'] * 3600) . ')</span><br/>';
                        if ($postres['close']) {
                            echo '<span class="red">帖子已删除！</span><br/>';
                        }
                        echo checkout(mb_substr($postres['text'], 0, 500), 0, 2);
                        if (mb_strlen($postres['text']) > 500)
                            echo '...<a href="index.php?act=post&amp;id=' . $postres['id'] . '">阅读全文</a>';
                        echo '</div>';
                    }
                }
                if ($filter)
                    echo '<div class="rmenu">当前主题已开启按作者筛选帖子</div>';
                if ($user_id)
                    $order = $set_forum['upfp'] ? 'DESC' : 'ASC';
                else
                    $order = ((empty($_SESSION['uppost'])) || ($_SESSION['uppost'] == 0)) ? 'ASC' : 'DESC';
                $req = db_query("SELECT `forum`.*, `users`.`sex`, `users`.`rights`, `users`.`lastdate`, `users`.`status`, `users`.`datereg`
                FROM `forum` LEFT JOIN `users` ON `forum`.`user_id` = `users`.`id`
                WHERE `forum`.`type` = 'm' AND `forum`.`refid` = ?" . ($rights >= 7 ? "" : " AND `forum`.`close` != '1'") . $sql . " ORDER BY `forum`.`id` " . $order . " LIMIT " . $start . ", " . $kmess, array ($id));
                if (($user_id && !$type1['edit'] && $set_forum['upfp']) || ($rights >= 7 && $set_forum['upfp'])) {
                    echo '<div class="gmenu"><form action="index.php?act=say&amp;id=' . $id . '" method="post">';
                    if ($set_forum['farea']) {
                        echo '<textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg"></textarea><br/>';
                        echo '<input type="checkbox" name="addfiles" value="1" /> 添加文件<br/>';
                    }
                    echo '<input type="submit" name="submit" value="回复"/>';
                    echo '</form></div>';
                }
                if ($rights == 3 || $rights >= 6)
                    echo '<form action="index.php?act=massdel" method="post">';
                $i = 1;
                while ($res = $req->fetch()) {
                    if ($res['close'])
                        echo '<div class="rmenu">';
                    else
                        echo ($i % 2) ? '<div class="list1">' : '<div class="list2">';
                    if ($set_user['avatar']) {
                        echo '<table cellpadding="0" cellspacing="0"><tr><td>';
                        if (file_exists(('../files/avatar/' . $res['user_id'] . '.png')))
                            echo '<img src="../files/avatar/' . $res['user_id'] . '.png" width="32" height="32" alt="' . $res['from'] . '" />&nbsp;';
                        else
                            echo '<img src="../images/empty.png" width="32" height="32" alt="' . $res['from'] . '" />&nbsp;';
                        echo '</td><td>';
                    }
                    if ($res['sex'])
                        echo '<img src="../theme/' . $set_user['skin'] . '/images/' . ($res['sex'] == 'm' ? 'm' : 'w') . ($res['datereg'] > $realtime - 86400 ? '_new' : '') . '.png" width="16" height="16" align="middle" />&nbsp;';
                    else
                        echo '<img src="../images/del.png" width="12" height="12" align="middle" />&nbsp;';
                    if ($user_id && $user_id != $res['user_id']) {
                        echo '<a href="../str/anketa.php?id=' . $res['user_id'] . '"><b>' . $res['from'] . '</b></a> ';
                    } else {
                        echo '<b>' . $res['from'] . '</b> ';
                    }
                    $user_rights = array (
                        3 => '(论坛版主)',
                        6 => '(超版)',
                        7 => '(管理)',
                        9 => '(超管)'
                    );
                    echo $user_rights[$res['rights'] ?? 0] ?? '';
                    echo ($realtime > $res['lastdate'] + 300 ? '<span class="red"> [离线]</span> ' : '<span class="green"> [在线]</span> ');
                    if ($user_id && $user_id != $res['user_id']) {
                        echo '<a href="index.php?act=say&amp;id=' . $res['id'] . '&amp;start=' . $start . '">[回]</a>&nbsp;<a href="index.php?act=say&amp;id=' . $res['id'] . '&amp;start=' . $start . '&amp;cyt">[引]</a> ';
                    }
                    echo ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span><br />';
                    if (!empty($res['status']))
                        echo '<div class="status"><img src="../theme/' . $set_user['skin'] . '/images/label.png" alt="" align="middle"/>&nbsp;' . $res['status'] . '</div>';
                    if ($set_user['avatar'])
                        echo '</td></tr></table>';
                    $text = $res['text'];
                    if ($set_forum['postcut']) {
                        switch ($set_forum['postcut']) {
                            case 2:
                                $cut = 1000;
                                break;

                            case 3:
                                $cut = 3000;
                                break;
                                default :
                            $cut = 500;
                        }
                    }
                    if ($set_forum['postcut'] && mb_strlen($text) > $cut) {
                        $text = mb_substr($text, 0, $cut);
                        $text = checkout($text, 1, 0);
                        $text = preg_replace('#\[c\](.*?)\[/c\]#si', '<div class="quote">\1</div>', $text);
                        echo $text . '...<br /><a href="index.php?act=post&amp;id=' . $res['id'] . '">阅读全文 &gt;&gt;</a>';
                    } else {
                        $text = checkout($text, 1, 1);
                        if ($set_user['smileys'])
                            $text = smileys($text, $res['rights'] ? 1 : 0);
                        echo $text;
                    }
                    if ($res['kedit']) {
                        $dizm = date("m-d H:i", $res['tedit'] + $set_user['sdvig'] * 3600);
                        echo '<br /><span class="gray"><small>编辑：<b>' . $res['edit'] . '</b>（' . $dizm . '）<b>[' . $res['kedit'] . ']</b></small></span>';
                    }
                    $freq = db_query("SELECT * FROM `cms_forum_files` WHERE `post` = ?", array ($res['id']));
                    if ($freq->rowCount() > 0) {
                        $fres = $freq->fetch();
                        $fls = round(filesize('./files/' . $fres['filename']) / 1024, 2);
                        echo '<br /><span class="gray">附件：';
                        $att_ext = strtolower(format('./files/' . $fres['filename']));
                        $pic_ext = array (
                            'gif',
                            'jpg',
                            'jpeg',
                            'png'
                        );
                        if (in_array($att_ext, $pic_ext)) {
                            echo '<div><a href="index.php?act=file&amp;id=' . $fres['id'] . '">';
                            echo '<img src="thumbinal.php?file=' . (urlencode($fres['filename'])) . '" alt="点击查看大图" /></a></div>';
                        } else {
                            echo '<br /><a href="index.php?act=file&amp;id=' . $fres['id'] . '">' . $fres['filename'] . '</a>';
                        }
                        echo '（' . $fls . ' KB）<br/>';
                        echo '下载次数：' . $fres['dlcount'] . ' 次</span>';
                    }
                    if ((($rights == 3 || $rights >= 6) && $rights >= $res['rights']) || ($res['user_id'] == $user_id && !$set_forum['upfp'] && ($start + $i) == $colmes && $res['time'] > $realtime - 300)
                        || ($res['user_id'] == $user_id && $set_forum['upfp'] && $start == 0 && $i == 1 && $res['time'] > $realtime - 300)) {
                        echo '<div class="sub">';
                        if ($rights == 3 || $rights >= 6)
                            echo '<input type="checkbox" name="delch[]" value="' . $res['id'] . '"/>&nbsp;';
                        echo '<a href="index.php?act=editpost&amp;id=' . $res['id'] . '">编辑</a> | ';
                        if ($rights >= 7 && $res['close'] == 1)
                            echo '<a href="index.php?act=editpost&amp;do=restore&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">恢复</a> | ';
                        echo '<a href="index.php?act=editpost&amp;do=del&amp;id=' . $res['id'] . '">删除</a>';
                        if ($res['close']) {
                            echo '<div class="red">帖子删除者：<b>' . $res['close_who'] . '</b></div>';
                        } elseif (!empty($res['close_who'])) {
                            echo '<div class="green">帖子恢复者：<b>' . $res['close_who'] . '</b></div>';
                        }
                        if ($rights == 3 || $rights >= 6)
                            echo '<div class="gray">' . $res['ip'] . ' - ' . $res['soft'] . '</div>';
                        echo '</div>';
                    }
                    echo '</div>';
                    ++$i;
                }
                if ($rights == 3 || $rights >= 6) {
                    echo '<div class="rmenu"><input type="submit" value=" 删除 "/></div>';
                    echo '</form>';
                }
                if (($user_id && !$type1['edit'] && !$set_forum['upfp']) || ($rights >= 7 && !$set_forum['upfp'])) {
                    echo '<div class="gmenu"><form action="index.php?act=say&amp;id=' . $id . '" method="post">';
                    if ($set_forum['farea']) {
                        echo '<textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg"></textarea><br/>';
                        echo '<input type="checkbox" name="addfiles" value="1" /> 添加文件<br/>';
                    }
                    echo '<input type="submit" name="submit" value="回复"/>';
                    echo '</form></div>';
                }
                echo '<div class="phdr"><a name="down" id="down"></a><a href="#up"><img src="../theme/' . $set_user['skin'] .
                    '/images/up.png" alt="向上" width="20" height="10" border="0"/></a>&nbsp;&nbsp;帖子总数：' . $colmes . '</div>';
                if ($colmes > $kmess) {
                    echo '<p>' . pagenav('index.php?id=' . $id . '&amp;', $start, $colmes, $kmess) . '</p>';
                    echo '<p><form action="index.php" method="get"><input type="hidden" name="id" value="' . $id . '"/><input type="text" name="page" size="2"/><input type="submit" value="跳转页面 &gt;&gt;"/></form></p>';
                } else {
                    echo '<br />';
                }
                if ($rights == 3 || $rights >= 6) {
                    echo '<p><div class="func">';
                    echo $topic_vote ? '<a href="index.php?act=editvote&amp;id=' . $id . '">编辑投票</a><br/><a href="index.php?act=delvote&amp;id=' . $id . '">删除投票</a><br/>'
                        : '<a href="index.php?act=addvote&amp;id=' . $id . '">添加投票</a><br/>';
                    echo "<a href='index.php?act=ren&amp;id=" . $id . "'>重命名主题</a><br/>";
                    if ($type1['edit'] == 1)
                        echo "<a href='index.php?act=close&amp;id=" . $id . "&amp;token=" . csrf_token() . "'>开放主题</a><br/>";
                    else
                        echo "<a href='index.php?act=close&amp;id=" . $id . "&amp;closed&amp;token=" . csrf_token() . "'>关闭主题</a><br/>";
                    if ($type1['close'] == 1)
                        echo "<a href='index.php?act=restore&amp;id=" . $id . "&amp;token=" . csrf_token() . "'>恢复主题</a><br/>";
                    echo "<a href='index.php?act=deltema&amp;id=" . $id . "'>删除主题</a><br/>";
                    if ($type1['vip'] == 1)
                        echo "<a href='index.php?act=vip&amp;id=" . $id . "&amp;token=" . csrf_token() . "'>取消置顶</a>";
                    else
                        echo "<a href='index.php?act=vip&amp;id=" . $id . "&amp;vip&amp;token=" . csrf_token() . "'>置顶主题</a>";
                    echo "<br/><a href='index.php?act=per&amp;id=" . $id . "'>移动主题</a></div></p>";
                }
                if ($user_id) {
                    $onltime = $realtime - 300;
                    $online_u = db_query("SELECT COUNT(*) FROM `users` WHERE `lastdate` > " . $onltime . " AND `place` = ?", array ('forum,' . $id))->fetchColumn();
                    $online_g = db_query("SELECT COUNT(*) FROM `cms_guests` WHERE `lastdate` > " . $onltime . " AND `place` = ?", array ('forum,' . $id))->fetchColumn();
                    echo '<a href="index.php?act=who&amp;id=' . $id . '">谁在这里？&nbsp;(' . $online_u . '&nbsp;/&nbsp;' . $online_g . ')</a><br/>';
                }
                if ($filter)
                    echo '<div><a href="index.php?act=filter&amp;id=' . $id . '&amp;do=unset">取消筛选</a></div>';
                else
                    echo '<div><a href="index.php?act=filter&amp;id=' . $id . '&amp;start=' . $start . '">筛选帖子</a></div>';
                echo '<a href="index.php?act=tema&amp;id=' . $id . '">下载主题</a>';
                break;

            default:
                echo '<p><b>错误！</b><br />主题已删除或不存在！</p>';
                break;
        }
    } else {
        forum_new(1);
        echo '<div class="phdr">';
        echo '<b>论坛</b></div>';
        $req = db_query("SELECT `id`, `text`, `soft` FROM `forum` WHERE `type`='f' ORDER BY `realid`");
        $i = 0;
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            $count = db_query("SELECT COUNT(*) FROM `forum` WHERE `type`='r' and `refid`=?", array ($res['id']))->fetchColumn();
            echo '<a href="index.php?id=' . $res['id'] . '">' . $res['text'] . '</a> [' . $count . ']';
            if (!empty($res['soft']))
                echo '<div class="sub"><span class="gray">' . $res['soft'] . '</span></div>';
            echo '</div>';
            ++$i;
        }
        $onltime = $realtime - 300;
        $online_u = db_query("SELECT COUNT(*) FROM `users` WHERE `lastdate` > " . $onltime . " AND `place` LIKE 'forum%'")->fetchColumn();
        $online_g = db_query("SELECT COUNT(*) FROM `cms_guests` WHERE `lastdate` > " . $onltime . " AND `place` LIKE 'forum%'")->fetchColumn();
        echo '<div class="phdr">' . ($user_id ? '<a href="index.php?act=who">论坛在线用户</a>' : '论坛在线用户') . '&nbsp;(' . $online_u . '&nbsp;/&nbsp;' . $online_g . ')</div>';
        unset($_SESSION['fsort_id']);
        unset($_SESSION['fsort_users']);
    }

    $sql = ($rights == 9) ? "" : " AND `del` != '1'";
    if ($id && $tip == 'f') {
        $count = db_query("SELECT COUNT(*) FROM `cms_forum_files` WHERE `cat` = ?" . $sql, array ($id))->fetchColumn();
        if ($count > 0)
            echo '<p><a href="index.php?act=files&amp;c=' . $id . '">分区文件</a>&nbsp;(' . $count . ')</p>';
        else
            echo '<p>暂无附件</p>';
    } elseif ($id && $tip == 'r') {
        $count = db_query("SELECT COUNT(*) FROM `cms_forum_files` WHERE `subcat` = ?" . $sql, array ($id))->fetchColumn();
        if ($count > 0)
            echo '<p><a href="index.php?act=files&amp;s=' . $id . '">子分区文件</a>&nbsp;(' . $count . ')</p>';
        else
            echo '<p>暂无附件</p>';
    } elseif ($id && $tip == 't') {
        $count = db_query("SELECT COUNT(*) FROM `cms_forum_files` WHERE `topic` = ?" . $sql, array ($id))->fetchColumn();
        if ($count > 0)
            echo '<p><a href="index.php?act=files&amp;t=' . $id . '">主题文件</a>&nbsp;(' . $count . ')</p>';
        else
            echo '<p>暂无附件</p>';
    } else {
        $sql = ($rights == 9) ? '' : " WHERE `del` != '1'";
        $count = db_query("SELECT COUNT(*) FROM `cms_forum_files`" . $sql)->fetchColumn();
        if ($count > 0)
            echo '<p><a href="index.php?act=files">论坛文件</a>&nbsp;(' . $count . ')</p>';
        else
            echo '<p>暂无附件</p>';
    }
    echo '<p>' . ($id ? '<a href="index.php">返回论坛</a><br />' : '') . '<a href="search.php">搜索论坛</a>';
    if (!$id) {
        echo '<br /><a href="index.php?act=read">论坛规则</a><br/>';
        echo '<a href="index.php?act=moders&amp;id=' . $id . '">版主列表</a><br />';
        echo '<a href="index.php?act=faq">FAQ</a>';
    }
    echo '</p>';
    if (!$user_id) {
        if ((empty($_SESSION['uppost'])) || ($_SESSION['uppost'] == 0)) {
            echo "<a href='index.php?id=" . $id . "&amp;page=" . $page . "&amp;newup'>最新回复在前</a><br/>";
        } else {
            echo "<a href='index.php?id=" . $id . "&amp;page=" . $page . "&amp;newdown'>最新回复在后</a><br/>";
        }
    }
}
require_once("../incfiles/end.php");
?>