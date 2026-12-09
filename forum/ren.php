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

if ($rights == 3 || $rights >= 6) {
    if (empty ($_GET['id'])) {
        require_once ("../incfiles/head.php");
        echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    $id = intval(check($_GET['id']));

    $typ = db_query("select * from `forum` where id=?", array ($id));
    $ms = $typ->fetch();
    if (($ms['type'] ?? null) != "t") {
        require_once ("../incfiles/head.php");
        echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
        require_once ("../incfiles/end.php");
        exit;
    }
    if (isset ($_POST['submit'])) {
        if (empty ($_POST['nn'])) {
            require_once ("../incfiles/head.php");
            echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        $nn = check(trim($_POST['nn']));

        $pt = db_query("select * from `forum` where type='t' and refid=? and text=?", array ($ms['refid'], $nn));
        if ($pt->rowCount() != 0) {
            require_once ("../incfiles/head.php");
            echo "错误！该板块中已存在同名主题<br/><a href='index.php?act=ren&amp;id=" . $id . "'>重试</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        db_query("update `forum` set  text=? where id=?", array ($nn, $id));
        header("Location: index.php?id=$id");
    }
    else {
        require_once ("../incfiles/head.php");
        echo "<form action='index.php?act=ren&amp;id=" . $id . "' method='post'>重命名主题：<br/><input type='text' name='nn' value='" . $ms['text'] . "'/><br/><input type='submit' name='submit' value='Ok!'/></form>";
    }
}
else {
    require_once ("../incfiles/head.php");
    echo "无权访问！<br>";
}
echo "<a href='index.php?'>返回论坛</a><br/>";

?>