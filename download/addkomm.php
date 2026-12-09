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

if ($user_id && empty($ban['1']) && empty($ban['10']) && ($set['mod_down_comm'] || $rights >= 7)) {
    if ($_GET['id'] == "") {
        require_once ("../incfiles/head.php");
        echo "未选择文件<br/><a href='?'>返回分类</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if (isset ($_POST['submit'])) {
        $flood = antiflood();
        if ($flood){
            require_once ('../incfiles/head.php');
            echo display_error('您发帖过于频繁<br />请等待 ' . $flood . ' 秒', '<a href="index.php?act=komm&amp;id=' . $id . '">返回</a>');
            require_once ('../incfiles/end.php');
            exit;
        }
        if ($_POST['msg'] == "") {
            require_once ("../incfiles/head.php");
            echo "您尚未输入消息！<br/><a href='?act=komm&amp;id=" . $id . "'>返回评论</a><br/>";
            require_once ('../incfiles/end.php');
            exit;
        }
        $msg = check(trim($_POST['msg']));
        $msg = mb_substr($msg, 0, 500);
        $agn = strtok($agn, ' ');
        db_query("insert into `download` values(0,?,'',?,'','komm',?,?,?,?,'')", array ($id, $realtime, $login, $ipp, $agn, $msg));
        $fpst = $datauser['komm'] + 1;
        db_query("UPDATE `users` SET
		`komm`=?,
		`lastpost` = ?
		WHERE `id`=?", array ($fpst, $realtime, $user_id));
        header("Location: index.php?act=komm&id=$id");
    }
    else {
        require_once ("../incfiles/head.php");
        echo "发表评论<br/><br/><form action='?act=addkomm&amp;id=" . $id .
        "' method='post'>
消息（最多 500 字）<br/>
<textarea rows='3' title='请输入评论' name='msg' ></textarea><br/><br/>
<input type='submit' title='点击发送' name='submit' value='添加' />
  </form><br/>";
        echo "<a href='../str/smile.php'>表情</a><br/>";
    }
}
else {
    require_once ("../incfiles/head.php");
    echo "您尚未登录！<br/>";
}
echo '<br/><br/><a href="?act=komm&amp;id=' . $id . '">返回评论</a><br/><a href="?act=view&amp;file=' . $id . '">返回文件</a><br/>';

?>