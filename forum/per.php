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
        if (empty ($_POST['razd'])) {
            require_once ("../incfiles/head.php");
            echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        $razd = intval(check($_POST['razd']));
        $typ1 = db_query("select * from `forum` where id=?", array ($razd));
        $ms1 = $typ1->fetch();
        if (($ms1['type'] ?? null) != "r") {
            require_once ("../incfiles/head.php");
            echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        db_query("update `forum` set  refid=? where id=?", array ($razd, $id));
        db_query("UPDATE `cms_forum_files` SET `cat` = ?, `subcat` = ? WHERE `topic` = ?", array ($ms1['refid'], $razd, $id));
        header("Location: index.php?id=$id");
        exit;
    }
    else {
        require_once ("../incfiles/head.php");
        if (empty ($_GET['other'])) {
            $rz = db_query("select * from `forum` where id=?", array ($ms['refid']));
            $rz1 = $rz->fetch();
            $other = $rz1 ? $rz1['refid'] : 0;
        }
        else {
            $other = intval(check($_GET['other']));
        }
        $fr = db_query("select * from `forum` where id=? and type='f'", array ($other));
        $fr1 = $fr->fetch();
        if (!$fr1) {
            echo "错误！<br/><a href='index.php?'>返回论坛</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        echo '<div class="phdr"><b>移动主题</b></div>';
        echo '<div class="bmenu">分类：' . $fr1['text'] . '</div>';
        echo '<form action="index.php?act=per&amp;id=' . $id . '" method="post"><div class="gmenu"><p>选择板块：<br/>';
        echo "<select name='razd'>";
        $raz = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `type` = 'r' AND `id` != ? ORDER BY `realid` ASC", array ($other, $ms['refid']));
        while ($raz1 = $raz->fetch()) {
            echo '<option value="' . $raz1['id'] . '">' . $raz1['text'] . '</option>';
        }
        echo '</select><br/><input type="submit" name="submit" value="移动"/></p></div></form>';
        echo '<div class="phdr">其他分类</div>';
        $frm = db_query("SELECT * FROM `forum` WHERE `type` = 'f' AND `id` != ? ORDER BY `realid` ASC", array ($other));
        $i = 0;
        while ($frm1 = $frm->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo '<a href="index.php?act=per&amp;id=' . $id . '&amp;other=' . $frm1['id'] . '">' . $frm1['text'] . '</a></div>';
            ++$i;
        }
        echo '<div class="phdr"><a href="index.php">返回论坛</a></div>';
    }
}
else {
    header('location: ../index.php?err');
}

?>