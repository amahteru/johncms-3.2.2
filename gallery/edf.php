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

if ($rights >= 6) {
    if (empty ($_GET['id'])) {
        echo "错误<br/><a href='index.php'>返回相册</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $id = intval(trim($_GET['id']));
    $typ = db_query("select * from `gallery` where id=?", array ($id));
    $ms = $typ->fetch();
    if (($ms['type'] ?? null) != "ft") {
        echo "错误<br/><a href='index.php'>返回相册</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    if (isset ($_POST['submit'])) {
        $text = check($_POST['text'] ?? '');
        db_query("update `gallery` set text=? where id=?", array ($text, $id));
        header("location: index.php?id=$ms[refid]");
    }
    else {
        echo "编辑说明<br/><form action='index.php?act=edf&amp;id=" . $id . "' method='post'><textarea rows='3' name='text'>" . str_replace('<br />', "\r\n", $ms['text']) .
        "</textarea><br/><input type='submit' name='submit' value='确定'/></form><br/><a href='index.php?id=" . $ms['refid'] . "'>返回</a><br/>";
    }
}
else {
    header("location: index.php");
}

?>