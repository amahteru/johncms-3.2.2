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

if ($user_id && empty($ban['1']) && empty($ban['10']) && ($set['mod_gal_comm'] || $rights >= 7)) {
    if ($_GET['id'] == "") {
        echo "未选择照片<br/><a href='index.php'>返回相册</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $flood = antiflood();
    if ($flood){
        require_once ('../incfiles/head.php');
        echo display_error('您发送消息过于频繁<br />请等待 ' . $flood . ' 秒', '<a href="?act=komm&amp;id=' . $id . '">返回</a>');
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
        db_query("insert into `gallery` values(0,?,?,'km',?,?,'','',?,?)", array ($id, $realtime, $login, $msg, $ipp, $agn));
        if (empty ($datauser['komm'])) {
            $fpst = 1;
        }
        else {
            $fpst = $datauser['komm'] + 1;
        }
        db_query("UPDATE `users` SET
		`komm` = ?,
		`lastpost` = ?
		WHERE `id` = ?", array ($fpst, $realtime, $user_id));
        header("Location: index.php?act=komm&id=$id");
    }
    else {
        echo "发表评论（最多 500 字）<br/><br/><form action='index.php?act=addkomm&amp;id=" . $id .
        "' method='post'>
消息<br/>
<textarea rows='3' name='msg'></textarea><br/><br/>
<input type='submit' name='submit' value='发表' />
  </form><br/>";
        echo "<a href='../str/smile.php'>表情</a><br/>";
    }
}
else {
    echo '无权访问<br />';
}
echo '<br/><br/><a href="?act=komm&amp;id=' . $id . '">返回评论</a><br/><a href="index.php?id=' . $id . '">返回照片</a><br/>';
echo "<a href='index.php'>返回相册</a><br/>";

?>