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

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($user_id && empty($ban['1']) && empty($ban['10']) && ($set['mod_lib_comm'] || $rights >= 7)) {
    if (!$id) {
        echo "未选择文章<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $req = db_query("SELECT `moder`, `avtor` FROM `lib` WHERE `type` = 'bk' AND `id` = ? LIMIT 1", array ($id));
    $article = $req->fetch();
    if (!$article || (!$article['moder'] && $rights != 5 && $rights < 6 && $article['avtor'] !== $login)) {
        echo '<p>未选择文章<br/><a href="index.php">返回分类</a></p>';
        require_once ('../incfiles/end.php');
        exit;
    }
    $flood = antiflood();
    if ($flood){
        require_once ('../incfiles/head.php');
        echo display_error('您不能如此频繁地发表消息<br />请等待 ' . $flood . ' 秒。', '<a href="?act=komm&amp;id=' . $id . '">返回</a>');
        require_once ('../incfiles/end.php');
        exit;
    }
    if (isset ($_POST['submit'])) {
        if ($_POST['msg'] == "") {
            echo "您未输入消息！<br/><a href='index.php?act=komm&amp;id=" . $id . "'>返回评论</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        $msg = check(trim($_POST['msg']));
        $msg = mb_substr($msg, 0, 500);
        $agn = strtok($agn, ' ');
        db_query("INSERT INTO `lib` SET
        `refid` = ?,
        `time` = ?,
        `type` = 'komm',
        `avtor` = ?,
        `count` = ?,
        `text` = ?,
        `ip` = ?,
        `soft` = ?", array ($id, $realtime, $login, $user_id, $msg, $ipp, $agn));
        $fpst = $datauser['komm'] + 1;
        db_query("UPDATE `users` SET
		`komm`=?,
		`lastpost` = ?
		WHERE `id`=?", array ($fpst, $realtime, $user_id));
        echo '<p>评论添加成功<br />';
    }
    else {
        echo "<p>撰写评论<br/><br/><form action='?act=addkomm&amp;id=" . $id .
        "' method='post'>
消息（最多 500 字符）<br/>
<textarea rows='3' name='msg'></textarea><br/><br/>
<input type='submit' name='submit' value='添加' />
  </form><br/>";
        echo "<a href='../str/smile.php'>表情</a><br/>";
    }
    echo '<a href="?act=komm&amp;id=' . $id . '">返回评论</a></p>';
}
else {
    echo "<p>错误</p>";
}

?>