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

require_once ('../incfiles/head.php');

if (!$user_id || !$id || !empty($ban['1']) || !empty($ban['11'])) {
    echo display_error('数据不正确');
    require_once ('../incfiles/end.php');
    exit;
}
$req = db_query("SELECT * FROM `forum` WHERE `id` = ? AND `type` = 'm' " . ($rights >= 7 ? "" : " AND `close` != '1'") . " LIMIT 1", array ($id));
if ($req->rowCount()) {
    $res = $req->fetch();
    $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">=" : "<=") . " ?" . ($rights < 7 ? " AND `close` != '1'" : ''), array ($res['refid'], $id))->fetchColumn() / $kmess);
    $posts = db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` != ? AND `close` != '1'", array ($res['refid'], $id))->fetchColumn();
    $link = 'index.php?id=' . $res['refid'] . '&amp;page=' . $page;
    $error = false;
    if ($rights == 3 || $rights >= 6) {
        if ($res['user_id'] != $user_id) {
            $req_u = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($res['user_id']));
            if ($req_u->rowCount()) {
                $res_u = $req_u->fetch();
                if ($res_u['rights'] > $datauser['rights'])
                    $error = '您不能编辑职位高于您的用户的帖子<br /><a href="' . $link . '">返回</a>';
            }
        }
    }
    else {
        if ($res['user_id'] != $user_id)
            $error = '您正在尝试编辑他人的帖子<br /><a href="' . $link . '">返回</a>';
        if (!$error) {
            $req_m = db_query("SELECT * FROM `forum` WHERE `refid` = ? ORDER BY `id` DESC LIMIT 1", array ($res['refid']));
            $res_m = $req_m->fetch();
            if ($res_m['user_id'] != $user_id)
                $error = '您的帖子已不是最新回复，无法编辑<br /><a href="' . $link . '">返回</a>';
            elseif ($res['time'] < $realtime - 300)
                $error = '帖子发布已超过 5 分钟，无法编辑<br /><a href="' . $link . '">返回</a>';
        }
    }
}
else {
    $error = '帖子不存在或已被删除<br /><a href="index.php">论坛</a>';
}

if (!$error) {
    if (($do == 'restore' || $do == 'delete') && !csrf_check())
        $do = $do == 'delete' ? 'del' : '';
    switch ($do) {
            case 'restore' :
                if ($res['close'] == 1) {
                    $req_u = db_query("SELECT `postforum` FROM `users` WHERE `id` = ? LIMIT 1", array ($res['user_id']));
                    if ($req_u->rowCount()) {
                        $res_u = $req_u->fetch();
                        db_query("UPDATE `users` SET `postforum` = ? WHERE `id` = ? LIMIT 1", array ($res_u['postforum'] + 1, $res['user_id']));
                    }
                    db_query("UPDATE `forum` SET `close` = '0', `close_who` = ? WHERE `id` = ? LIMIT 1", array ($login, $id));
                    db_query("UPDATE `cms_forum_files` SET `del` = '0' WHERE `post` = ? LIMIT 1", array ($id));
                }
                header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
                exit;

            case 'delete' :
            if ($res['close'] != 1) {
                $req_u = db_query("SELECT `postforum` FROM `users` WHERE `id` = ? LIMIT 1", array ($res['user_id']));
                if ($req_u->rowCount()) {
                    $res_u = $req_u->fetch();
                    $postforum = $res_u['postforum'] > 0 ? $res_u['postforum'] - 1 : 0;
                    db_query("UPDATE `users` SET `postforum` = ? WHERE `id` = ? LIMIT 1", array ($postforum, $res['user_id']));
                }
            }
            if ($rights == 9 && !isset ($_GET['hide'])) {
                $req_f = db_query("SELECT * FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($id));
                if ($req_f->rowCount()) {
                    $res_f = $req_f->fetch();
                    unlink('files/' . $res_f['filename']);
                    db_query("DELETE FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($id));
                }
                $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">" : "<") . " ?", array ($res['refid'], $id))->fetchColumn() / $kmess);
                db_query("DELETE FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
                if (!$posts) {
                    header('Location: index.php?act=deltema&id=' . $res['refid']);
                }
                else {
                    header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
                }
            }
            else {
                $req_f = db_query("SELECT * FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($id));
                if ($req_f->rowCount()) {
                    db_query("UPDATE `cms_forum_files` SET `del` = '1' WHERE `post` = ? LIMIT 1", array ($id));
                }
                if (!$posts) {
                    $res_l = db_query("SELECT `refid` FROM `forum` WHERE `id` = ? LIMIT 1", array ($res['refid']))->fetch();
                    db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? AND `type` = 't' LIMIT 1", array ($login, $res['refid']));
                    header('Location: index.php?id=' . $res_l['refid']);
                }
                else {
                    db_query("UPDATE `forum` SET `close` = '1', `close_who` = ? WHERE `id` = ? LIMIT 1", array ($login, $id));
                    header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
                }
            }
            break;

        case 'del' :
            echo '<div class="phdr"><b>论坛：</b>删除帖子</div>';
            echo '<div class="rmenu"><p>';
            if (!$posts)
                echo '注意！<br />这是该主题的最后一个帖子。如果将其删除，主题本身也将被' . ($rights >= 7 ? '隐藏' : '删除') . '<br />';
            echo '您确定要删除吗？';
            echo '</p><p><a href="' . $link . '">不删除</a> | <a href="index.php?act=editpost&amp;do=delete&amp;id=' . $id . '&amp;token=' . csrf_token() . '">删除</a>';
            if ($rights == 9)
                echo ' | <a href="index.php?act=editpost&amp;do=delete&amp;hide&amp;id=' . $id . '&amp;token=' . csrf_token() . '">隐藏</a>';
            echo '</p></div>';
            echo '<div class="phdr"><small>如果删除，论坛发帖计数将减少 1</small></div>';
            break;

        default :
            if (isset ($_POST['submit'])) {
                if (empty ($_POST['msg'])) {
                    echo display_error('您未输入内容！<br/><a href="index.php?act=editpost&amp;id=' . $id . '">重试</a>');
                    require_once ('../incfiles/end.php');
                    exit;
                }
                $msg = trim($_POST['msg']);
                db_query("UPDATE `forum` SET
                `tedit` = ?,
                `edit` = ?,
                `kedit` = ?,
                `text` = ?
                WHERE `id` = ?", array ($realtime, $login, $res['kedit'] + 1, $msg, $id));
                header('Location: index.php?id=' . $res['refid'] . '&page=' . $page);
            }
            else {
                echo '<div class="phdr"><b>论坛：</b>编辑帖子</div>';
                echo '<div class="rmenu"><form action="?act=editpost&amp;id=' . $id . '&amp;start=' . $start . '" method="post">';
                echo '<textarea cols="' . $set_forum['farea_w'] . '" rows="' . $set_forum['farea_h'] . '" name="msg">' . htmlentities($res['text'], ENT_QUOTES, 'UTF-8') . '</textarea><br/>';
                echo "<input type='submit' title='点击发送' name='submit' value='发送'/></form></div>";
                echo '<div class="phdr"><a href="../str/smile.php">表情</a></div>';
                echo '<p><a href="' . $link . '">返回</a></p>';
            }
    }
}
else {
    echo display_error($error);
}

require_once ('../incfiles/end.php');

?>