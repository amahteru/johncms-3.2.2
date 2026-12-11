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

define('_IN_JOHNCMS', 1);

$headmod = 'sitetop';
$textl = '活跃排行榜';
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

function get_top($order = 'postforum') {
    $req = db_query("SELECT * FROM `users` WHERE `" . $order . "` > 0 ORDER BY `" . $order . "` DESC LIMIT 9");
    if ($req->rowCount()) {
        $out = '';
        $i = 0;
        while ($res = $req->fetch()) {
            $out .= ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            $out .= show_user($res, 1, 0, ' (' . $res[$order] . ')') . '</div>';
            ++$i;
        }
        return $out;
    }
    else {
        return '<div class="menu"><p>列表为空</p></div>';
    }
}

$top_karma = $set_karma['on'] ? ' | <a href="users_top.php?act=karma">声望</a>' : '';
switch ($act) {
    case 'guest':
        echo '<p><a href="users_top.php?act=forum">论坛</a> | 留言板 | <a href="users_top.php?act=chat">聊天室</a> | <a href="users_top.php?act=vic">问答</a> | <a href="users_top.php?act=bal">积分</a> | <a href="users_top.php?act=kom">评论</a>' . $top_karma . '</p>';
        echo '<div class="phdr"><b>留言板活跃榜</b></div>';
        echo get_top('postguest');
        echo '<div class="phdr"><a href="../str/guest.php">返回留言板</a></div>';
        break;
    case 'chat':
        echo '<p><a href="users_top.php?act=forum">论坛</a> | <a href="users_top.php?act=guest">留言板</a> | 聊天室 | <a href="users_top.php?act=vic">问答</a> | <a href="users_top.php?act=bal">积分</a> | <a href="users_top.php?act=kom">评论</a>' . $top_karma . '</p>';
        echo '<div class="phdr"><b>聊天室活跃榜</b></div>';
        echo get_top('postchat');
        echo '<div class="phdr"><a href="../chat/index.php">返回聊天室</a></div>';
        break;
    case 'vic':
        echo '<p><a href="users_top.php?act=forum">论坛</a> | <a href="users_top.php?act=guest">留言板</a> | <a href="users_top.php?act=chat">聊天室</a> | 问答 | <a href="users_top.php?act=bal">积分</a> | <a href="users_top.php?act=kom">评论</a>' . $top_karma . '</p>';
        echo '<div class="phdr"><b>问答达人榜</b></div>';
        echo get_top('otvetov');
        echo '<div class="phdr"><a href="../chat/index.php">返回聊天室</a></div>';
        break;
    case 'bal':
        echo '<p><a href="users_top.php?act=forum">论坛</a> | <a href="users_top.php?act=guest">留言板</a> | <a href="users_top.php?act=chat">聊天室</a> | <a href="users_top.php?act=vic">问答</a> | 积分 | <a href="users_top.php?act=kom">评论</a>' . $top_karma . '</p>';
        echo '<div class="phdr"><b>游戏积分榜</b></div>';
        echo get_top('balans');
        echo '<div class="phdr"><a href="../index.php">返回首页</a></div>';
        break;
    case 'kom':
        echo '<p><a href="users_top.php?act=forum">论坛</a> | <a href="users_top.php?act=guest">留言板</a> | <a href="users_top.php?act=chat">聊天室</a> | <a href="users_top.php?act=vic">问答</a> | <a href="users_top.php?act=bal">积分</a> | 评论' . $top_karma . '</p>';
        echo '<div class="phdr"><b>评论活跃榜</b></div>';
        echo get_top('komm');
        echo '<div class="phdr"><a href="../index.php">返回首页</a></div>';
        break;
    case 'karma':
        if ($set_karma['on']) {
            echo '<p><a href="users_top.php?act=forum">论坛</a> | <a href="users_top.php?act=guest">留言板</a> | <a href="users_top.php?act=chat">聊天室</a> | <a href="users_top.php?act=vic">问答</a> | <a href="users_top.php?act=bal">积分</a> | <a href="users_top.php?act=kom">评论</a> | 声望</p>';
            echo '<div class="phdr"><b>声望排行榜</b></div>';
            echo get_top('karma');
            echo '<div class="phdr"><a href="../index.php">返回首页</a></div>';
        }
        break;
    default:
        echo '<p>论坛 | <a href="users_top.php?act=guest">留言板</a> | <a href="users_top.php?act=chat">聊天室</a> | <a href="users_top.php?act=vic">问答</a> | <a href="users_top.php?act=bal">积分</a> | <a href="users_top.php?act=kom">评论</a>' . $top_karma . '</p>';
        echo '<div class="phdr"><b>论坛活跃榜</b></div>';
        echo get_top('postforum');
        echo '<div class="phdr"><a href="../forum/index.php">返回论坛</a></div>';
}

echo '<p><a href="../index.php?act=users">社区成员</a></p>';
require_once ('../incfiles/end.php');

?>