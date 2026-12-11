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

defined('_IN_JOHNADM') or die('禁止直接访问');

if ($rights < 7) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 聊天室管理</div>';
switch ($mod) {
    case 'del' :
        if (empty ($_GET['id'])) {
            echo "错误！<br/><a href='index.php?act=mod_chat'>返回聊天室管理</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        $typ = db_query("select * from `chat` where id=?", array ($id));
        $ms = $typ->fetch();
        if (($ms['type'] ?? null) != "r") {
            echo "错误！<br/><a href='index.php?act=mod_chat'>返回聊天室管理</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        switch ($ms['type']) {
            case 'r' :
                if (isset ($_GET['yes']) && csrf_check()) {
                    $mes = db_query("select * from `chat` where refid=?", array ($id));
                    while ($mes1 = $mes->fetch()) {
                        db_query("delete from `chat` where `id`=?", array ($mes1['id']));
                    }
                    db_query("delete from `chat` where `id`=?", array ($id));
                    header("Location: index.php?act=mod_chat");
                }
                else {
                    echo "确定要删除房间 $ms[text] 吗？<br/><a href='index.php?act=mod_chat&amp;mod=del&amp;id=" . $id . "&amp;yes&amp;token=" . csrf_token() . "'>是</a> | <a href='index.php?act=mod_chat'>否</a><br/>";
                }
                break;
            default :
                echo "错误！<br/><a href='index.php?act=mod_chat'>返回聊天室管理</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
                break;
        }
        break;

    case 'add' :
        if (isset ($_POST['submit'])) {
            if ((empty ($_POST['tr'])) && (empty ($_POST['nr']))) {
                echo "请输入房间名称！<br/><a href='index.php?act=mod_chat&amp;mod=add'>重试</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            $nr = check($_POST['nr']);
            $tr = check($_POST['tr']);
            if ($tr == "vik") {
                $nr = "问答";
            }
            if ($tr == "in") {
                $nr = "私密";
            }
            $q = db_query("select * from `chat` where type='r' order by realid desc");
            $q1 = $q->rowCount();
            if ($q1 == 0) {
                $rid = 1;
            }
            else {
                while ($arr = $q->fetch()) {
                    $arr1[] = $arr['realid'];
                }
                $rid = $arr1[0] + 1;
            }
            db_query("INSERT INTO `chat` SET
            `realid` = ?,
            `type` = 'r',
            `dpar` = ?,
            `text` = ?", array ($rid, $tr, $nr));
            header("Location: index.php?act=mod_chat");
        }
        else {
            echo "添加房间：<br/><form action='index.php?act=mod_chat&amp;mod=add' method='post'>房间类型<br/><select name='tr'><option value=''>普通</option>";
            $v = db_query("select * from `chat` where type='r' and dpar='vik'");
            $v1 = $v->rowCount();
            $a = db_query("select * from `chat` where type='r' and dpar='in'");
            $a1 = $a->rowCount();
            if ($v1 == 0) {
                echo "<option value='vik'>问答</option>";
            }
            if ($a1 == 0) {
                echo "<option value='in'>私密</option>";
            }
            echo "</select><br/>房间名称（仅普通房间）：<br/><input type='text' name='nr'/><br/><input type='submit' name='submit' value='确定'/><br/></form>";
            echo "<a href='index.php?act=mod_chat'>返回聊天室管理</a><br/>";
        }
        break;

    case 'edit' :
        if (!$id) {
            echo "错误！<br/><a href='index.php?act=mod_chat'>返回聊天室管理</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        $typ = db_query("select * from `chat` where id=?", array ($id));
        $ms = $typ->fetch();
        if (($ms['type'] ?? null) != "r") {
            echo "错误！<br/><a href='index.php?act=mod_chat'>返回聊天室管理</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }
        if (isset ($_POST['submit'])) {
            if ((empty ($_POST['tr'])) && ((empty ($_POST['nr'])) || $_POST['nr'] == "问答" || $_POST['nr'] == "私密")) {
                echo "请输入新的房间名称！<br/><a href='index.php?act=mod_chat&amp;mod=edit&amp;id=" . $id . "'>重试</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            $nr = check(trim($_POST['nr']));
            $tr = check(trim($_POST['tr']));
            if ($tr == "vik") {
                $nr = "问答";
            }
            if ($tr == "in") {
                $nr = "私密";
            }
            db_query("update `chat` set  dpar=?,text=? where id=?", array ($tr, $nr, $id));
            header("Location: index.php?act=mod_chat");
        }
        else {
            echo "编辑房间<br/><form action='index.php?act=mod_chat&amp;mod=edit&amp;id=" . $id . "' method='post'>房间类型<br/><select name='tr'>";
            $v = db_query("select * from `chat` where type='r' and dpar='vik'");
            $v1 = $v->rowCount();
            $a = db_query("select * from `chat` where type='r' and dpar='in'");
            $a1 = $a->rowCount();
            if (empty ($ms['dpar'])) {
                echo "<option value=''>普通</option>";
                if ($v1 == 0) {
                    echo "<option value='vik'>问答</option>";
                }
                if ($a1 == 0) {
                    echo "<option value='in'>私密</option>";
                }
            }

            if ($ms['dpar'] == "vik") {
                echo "<option value='vik'>问答</option><option value=''>普通</option>";
                if ($a1 == 0) {
                    echo "<option value='in'>私密</option>";
                }
            }

            if ($ms['dpar'] == "in") {
                echo "<option value='in'>私密</option><option value=''>普通</option>";
                if ($v1 == 0) {
                    echo "<option value='vik'>问答</option>";
                }
            }
            echo "</select><br/>修改名称（仅普通房间）：<br/><input type='text' name='nr' value='" . $ms['text'] . "'/><br/><input type='submit' name='submit' value='确定'/><br/></form>";
        }
        echo "<a href='index.php?act=mod_chat'>返回聊天室管理</a><br/>";
        break;

    case 'up' :
        if ($id && csrf_check()) {
            $req = db_query("SELECT `realid` FROM `chat` WHERE `type` = 'r' AND `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $sort = $res['realid'];
                $req = db_query("SELECT * FROM `chat` WHERE `type` = 'r' AND `realid` < ? ORDER BY `realid` DESC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['realid'];
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_chat');
        break;

    case 'down' :
        if ($id && csrf_check()) {
            $req = db_query("SELECT `realid` FROM `chat` WHERE `type` = 'r' AND `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $sort = $res['realid'];
                $req = db_query("SELECT * FROM `chat` WHERE `type` = 'r' AND `realid` > ? ORDER BY `realid` ASC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['realid'];
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `chat` SET `realid` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_chat');
        break;

    default :
        $req = db_query("SELECT * FROM `chat` WHERE `type` = 'r' ORDER BY `realid`");
        $i = 0;
        while ($res = $req->fetch()) {
            echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
            echo '<b>' . $res['text'] . '</b><br />';
            echo '<div class="sub"><a href="index.php?act=mod_chat&amp;mod=up&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">上移</a> | ';
            echo '<a href="index.php?act=mod_chat&amp;mod=down&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">下移</a> | ';
            echo '<a href="index.php?act=mod_chat&amp;mod=edit&amp;id=' . $res['id'] . '">编辑</a> | ';
            echo '<a href="index.php?act=mod_chat&amp;mod=del&amp;id=' . $res['id'] . '">删除</a></div></div>';
            ++$i;
        }
        echo '<div class="gmenu"><form action="index.php?act=mod_chat&amp;mod=add" method="post"><input type="submit" value="添加房间" /></form></div>';
        echo '<div class="phdr"><a href="../chat/index.php">进入聊天室</a></div>';
}

echo '<p>' . ($mod ? '<a href="index.php?act=mod_chat">聊天室管理</a><br />' : '') . '<a href="index.php">管理面板</a></p>';

?>