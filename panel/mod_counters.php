<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS v.1.1.0                     30.05.2008                             //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@gazenwagen.com                  //
// Олег Касьянов aka AlkatraZ          alkatraz@gazenwagen.com                //
//                                                                            //
// Плагиат и удаление копирайтов заруганы на ближайших родственников!!!       //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNADM') or die('禁止直接访问');

if ($rights < 9) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}

switch ($mod) {
    case 'view' :
        if ($id) {
            $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                if (isset ($_GET['go']) && $_GET['go'] == 'on' && csrf_check()) {
                    db_query("UPDATE `cms_counters` SET `switch` = '1' WHERE `id` = ?", array ($id));
                    $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
                }
                elseif (isset ($_GET['go']) && $_GET['go'] == 'off' && csrf_check()) {
                    db_query("UPDATE `cms_counters` SET `switch` = '0' WHERE `id` = ?", array ($id));
                    $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
                }
                $res = $req->fetch();
                echo '<div class="phdr"><b>查看统计代码</b></div>';
                echo '<div class="menu">' . ($res['switch'] == 1 ? '<font color="#00AA00">[启用]</font>' : '<font color="#FF0000">[已停用]</font>') . '&nbsp;<b>' . $res['name'] . '</b></div>';
                echo ($res['switch'] == 1 ? '<div class="gmenu">' : '<div class="rmenu">') . '<p><u>方案 1</u><br />' . $res['link1'] . '</p>';
                echo '<p><u>方案 2</u><br />' . $res['link2'] . '</p>';
                echo '<p><u>显示模式</u><br />';
                switch ($res['mode']) {
                    case 2 :
                        echo '所有页面均显示方案 1';
                        break;
                    case 3 :
                        echo '所有页面均显示方案 2';
                        break;
                    default :
                        echo '首页显示方案 1，其他页面显示方案 2';
                }
                echo '</p></div>';
                echo '<div class="phdr">' . ($res['switch'] == 1 ? '<a href="index.php?act=mod_counters&amp;mod=view&amp;go=off&amp;id=' . $id . '&amp;token=' . csrf_token() . '">停用</a>' : '<a href="index.php?act=mod_counters&amp;mod=view&amp;go=on&amp;id=' . $id . '&amp;token=' . csrf_token() . '">启用</a>') . ' | <a href="index.php?act=mod_counters&amp;mod=edit&amp;id=' . $id . '">编辑</a> | <a href="index.php?act=mod_counters&amp;mod=del&amp;id=' . $id . '">删除</a></div>';
            }
            else {
                echo display_error('数据无效');
            }
        }
        break;

    case 'up' :
        if ($id && csrf_check()) {
            $req = db_query("SELECT `sort` FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $sort = $res['sort'];
                $req = db_query("SELECT * FROM `cms_counters` WHERE `sort` < ? ORDER BY `sort` DESC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['sort'];
                    db_query("UPDATE `cms_counters` SET `sort` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `cms_counters` SET `sort` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_counters');
        break;

    case 'down' :
        if ($id && csrf_check()) {
            $req = db_query("SELECT `sort` FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $sort = $res['sort'];
                $req = db_query("SELECT * FROM `cms_counters` WHERE `sort` > ? ORDER BY `sort` ASC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['sort'];
                    db_query("UPDATE `cms_counters` SET `sort` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `cms_counters` SET `sort` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_counters');
        break;

    case 'del' :
        if (!$id) {
            echo '<p><b>错误！</b><br/><a href="index.php?act=mod_counters">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ?", array ($id));
        if ($req->rowCount() == 1) {
            if (isset ($_POST['submit'])) {
                db_query("DELETE FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
                echo '<p>统计代码已删除！<br/><a href="index.php?act=mod_counters">继续</a></p>';
                require_once ("../incfiles/end.php");
                exit;
            }
            else {
                echo '<form action="index.php?act=mod_counters&amp;mod=del&amp;id=' . $id . '" method="post">';
                echo '<div class="phdr"><b>删除统计代码</b></div>';
                $res = $req->fetch();
                echo '<div class="menu">统计代码：<br /><b>' . $res['name'] . '</b></div>';
                echo '<div class="rmenu"><p>确定要删除吗？</p><p><input type="submit" value="删除" name="submit" /></p></div>';
                echo '<div class="phdr"><a href="index.php?act=mod_counters">不删除（取消）</a></div></form>';
            }
        }
        else {
            echo '<p><b>错误！</b><br/>该统计代码不存在<br /><a href="index.php?act=mod_counters">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        break;

    case 'edit' :
        if (isset ($_POST['submit'])) {
            $name = isset ($_POST['name']) ? mb_substr(trim($_POST['name']), 0, 25) : '';
            $link1 = isset ($_POST['link1']) ? trim($_POST['link1']) : '';
            $link2 = isset ($_POST['link2']) ? trim($_POST['link2']) : '';
            $mode = isset ($_POST['mode']) ? intval($_POST['mode']) : 1;
            if (empty ($name) || empty ($link1)) {
                echo display_error('请填写必填字段<br /><a href="index.php?act=mod_counters&amp;mod=edit' . ($id ? '&amp;id=' . $id : '') . '">返回</a>');
                require_once ("../incfiles/end.php");
                exit;
            }
            echo '<div class="phdr"><b>预览</b></div>';
            echo '<div class="menu"><p><u>名称</u><br /><b>' . check($name) . '</b></p>';
            echo '<p><u>方案 1</u><br />' . $link1 . '</p>';
            echo '<p><u>方案 2</u><br />' . $link2 . '</p></div>';
            echo '<div class="rmenu">如果统计代码显示正常且无错误，请点击“保存”按钮。<br />否则请点击浏览器的“返回”按钮进行修改。</div>';
            echo '<form action="index.php?act=mod_counters&amp;mod=add" method="post">';
            echo '<input type="hidden" value="' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '" name="name" />';
            echo '<input type="hidden" value="' . htmlspecialchars($link1, ENT_QUOTES, 'UTF-8') . '" name="link1" />';
            echo '<input type="hidden" value="' . htmlspecialchars($link2, ENT_QUOTES, 'UTF-8') . '" name="link2" />';
            echo '<input type="hidden" value="' . $mode . '" name="mode" />';
            if ($id)
                echo '<input type="hidden" value="' . $id . '" name="id" />';
            echo '<div class="bmenu"><input type="submit" value="保存" name="submit" /></div>';
            echo '</form>';
        }
        else {
            $name = '';
            $link1 = '';
            $link2 = '';
            $mode = 0;
            if ($id) {
                $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
                if ($req->rowCount() > 0) {
                    $res = $req->fetch();
                    $name = $res['name'];
                    $link1 = htmlspecialchars($res['link1'], ENT_QUOTES, 'UTF-8');
                    $link2 = htmlspecialchars($res['link2'], ENT_QUOTES, 'UTF-8');
                    $mode = $res['mode'];
                    $switch = 1;
                }
                else {
                    echo '<p><b>错误！</b><br/><a href="index.php?act=mod_counters">返回</a></p>';
                    require_once ("../incfiles/end.php");
                    exit;
                }
            }
            echo '<form action="index.php?act=mod_counters&amp;mod=edit" method="post">';
            echo '<div class="phdr"><b>添加统计代码</b></div>';
            echo '<div class="menu"><u>名称</u><br /><input type="text" name="name" value="' . $name . '" /></div>';
            echo '<div class="menu"><u>方案 1</u><br /><small>首页代码：</small><br /><textarea rows="3" name="link1">' . $link1 . '</textarea></div>';
            echo '<div class="menu"><u>方案 2</u><br /><small>其他页面代码：</small><br /><textarea rows="3" name="link2">' . $link2 . '</textarea></div>';
            echo '<div class="menu"><u>显示模式</u><p><input type="radio" value="1" ' . ($mode == 0 || $mode == 1 ? 'checked="checked" ' : '') . 'name="mode" />&nbsp;默认<br /><div class="sub">首页显示方案 1，其他页面显示方案 2<br />如果未填写“方案 2”，统计代码将仅在首页显示。</div></p><p><input type="radio" value="2" ' . ($mode == 2 ? 'checked="checked" ' : '') . 'name="mode" />&nbsp;方案 1<br /><input type="radio" value="3" ' . ($mode == 3 ? 'checked="checked" ' : '') . 'name="mode" />&nbsp;方案 2</p></div>';
            echo '<div class="rmenu"><small>注意！<br />请确保输入的代码格式正确且符合 XML 标准。<br />如果点击“预览”后出现 XHTML 错误，请点击浏览器“返回”按钮回到此表单并修正错误。</small></div>';
            if ($id)
                echo '<input type="hidden" value="' . $id . '" name="id" />';
            echo '<div class="bmenu"><input type="submit" value="预览" name="submit" /></div>';
            echo '</form>';
        }
        break;

    case 'add' :
        $name = isset ($_POST['name']) ? mb_substr($_POST['name'], 0, 25) : '';
        $link1 = isset ($_POST['link1']) ? $_POST['link1'] : '';
        $link2 = isset ($_POST['link2']) ? $_POST['link2'] : '';
        $mode = isset ($_POST['mode']) ? intval($_POST['mode']) : 1;
        if (empty ($name) || empty ($link1)) {
            echo '<p><b>错误！</b><br/>请填写必填字段<br /><a href="index.php?act=mod_counters&amp;mod=edit' . ($id ? '&amp;id=' . $id : '') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        if ($id) {
            $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ?", array ($id));
            if ($req->rowCount() != 1) {
                echo display_error('数据无效');
                require_once ("../incfiles/end.php");
                exit;
            }
            db_query("UPDATE `cms_counters` SET
			`name` = ?,
			`link1` = ?,
			`link2` = ?,
			`mode` = ?
			WHERE `id` = ?", array (check($name), $link1, $link2, $mode, $id));
        }
        else {
            $req = db_query("SELECT `sort` FROM `cms_counters` ORDER BY `sort` DESC LIMIT 1");
            if ($req->rowCount() > 0) {
                $res = $req->fetch();
                $sort = $res['sort'] + 1;
            }
            else {
                $sort = 1;
            }
            db_query("INSERT INTO `cms_counters` SET
			`name` = ?,
			`sort` = ?,
			`link1` = ?,
			`link2` = ?,
			`mode` = ?", array (check($name), $sort, $link1, $link2, $mode));
        }
        echo '<div class="gmenu"><p>统计代码' . ($id ? '修改' : '添加') . '成功</p></div>';
        break;

    default :
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 统计代码管理</div>';
        $req = db_query("SELECT * FROM `cms_counters` ORDER BY `sort` ASC");
        if ($req->rowCount()) {
            $i = 0;
            while ($res = $req->fetch()) {
                echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                echo '<img src="../images/' . ($res['switch'] == 1 ? 'green' : 'red') . '.gif" width="16" height="16" class="left"/>&nbsp;';
                echo '<a href="index.php?act=mod_counters&amp;mod=view&amp;id=' . $res['id'] . '"><b>' . $res['name'] . '</b></a><br />';
                echo '<div class="sub"><a href="index.php?act=mod_counters&amp;mod=up&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">上移</a> | ';
                echo '<a href="index.php?act=mod_counters&amp;mod=down&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">下移</a> | ';
                echo '<a href="index.php?act=mod_counters&amp;mod=edit&amp;id=' . $res['id'] . '">编辑</a> | ';
                echo '<a href="index.php?act=mod_counters&amp;mod=del&amp;id=' . $res['id'] . '">删除</a></div></div>';
                ++$i;
            }
        }
        echo '<div class="phdr"><a href="index.php?act=mod_counters&amp;mod=edit">添加</a></div>';
}

echo '<p>' . ($mod ? '<a href="index.php?act=mod_counters">返回统计代码</a><br />' : '') . '<a href="index.php">管理面板</a></p>';

?>