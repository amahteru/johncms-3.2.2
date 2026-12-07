<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights < 9)
    die('Error: restricted access');

switch ($mod) {
    case 'view' :
        if ($id) {
            $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                if (isset ($_GET['go']) && $_GET['go'] == 'on') {
                    db_query("UPDATE `cms_counters` SET `switch` = '1' WHERE `id` = ?", array ($id));
                    $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
                }
                elseif (isset ($_GET['go']) && $_GET['go'] == 'off') {
                    db_query("UPDATE `cms_counters` SET `switch` = '0' WHERE `id` = ?", array ($id));
                    $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ? LIMIT 1", array ($id));
                }
                $res = $req->fetch();
                echo '<div class="phdr"><b>查看计数器</b></div>';
                echo '<div class="menu">' . ($res['switch'] == 1 ? '<font color="#00AA00">[ON]</font>' : '<font color="#FF0000">[OFF]</font>') . '&nbsp;<b>' . $res['name'] . '</b></div>';
                echo ($res['switch'] == 1 ? '<div class="gmenu">' : '<div class="rmenu">') . '<p><u>方案-1</u><br />' . $res['link1'] . '</p>';
                echo '<p><u>方案-2</u><br />' . $res['link2'] . '</p>';
                echo '<p><u>显示模式</u><br />';
                switch ($res['mode']) {
                    case 2 :
                        echo '所有页面都显示方案-1';
                        break;
                    case 3 :
                        echo '所有页面都显示方案-2';
                        break;
                    default :
                        echo '首页显示方案 1，其他页面显示方案-2';
                }
                echo '</p></div>';
                echo '<div class="phdr">' . ($res['switch'] == 1 ? '<a href="index.php?act=mod_counters&amp;mod=view&amp;go=off&amp;id=' . $id . '">停用</a>' : '<a href="index.php?act=mod_counters&amp;mod=view&amp;go=on&amp;id=' . $id . '">启用</a>') . ' | <a href="index.php?act=mod_counters&amp;mod=edit&amp;id=' . $id . '">改</a> | <a href="index.php?act=mod_counters&amp;mod=del&amp;id=' . $id . '">删除</a></div>';
            }
            else {
                echo display_error('数据有误');
            }
        }
        break;

    case 'up' :
        if ($id) {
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
        if ($id) {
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
                echo '<p>计数器已删除！<br/><a href="index.php?act=mod_counters">继续</a></p>';
                require_once ("../incfiles/end.php");
                exit;
            }
            else {
                echo '<form action="index.php?act=mod_counters&amp;mod=del&amp;id=' . $id . '" method="post">';
                echo '<div class="phdr"><b>删除计数器</b></div>';
                $res = $req->fetch();
                echo '<div class="menu">计数器：<br /><b>' . $res['name'] . '</b></div>';
                echo '<div class="rmenu"><p>确定要删除吗？</p><p><input type="submit" value="删除" name="submit" /></p></div>';
                echo '<div class="phdr"><a href="index.php?act=mod_counters">不删除（取消）</a></div></form>';
            }
        }
        else {
            echo '<p><b>错误！</b><br/>计数器不存在<br /><a href="index.php?act=mod_counters">返回</a></p>';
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
                echo display_error('必填项未填写<br /><a href="index.php?act=mod_counters&amp;mod=edit' . ($id ? '&amp;id=' . $id : '') . '">返回</a>');
                require_once ("../incfiles/end.php");
                exit;
            }
            echo '<div class="phdr"><b>预览</b></div>';
            echo '<div class="menu"><p><u>标题</u><br /><b>' . check($name) . '</b></p>';
            echo '<p><u>方案-1</u><br />' . $link1 . '</p>';
            echo '<p><u>方案-2</u><br />' . $link2 . '</p></div>';
            echo '<div class="rmenu">如果计数器显示正常、没有错误，请点击按钮 "保存设置".<br />否则请在浏览器中点击 "返回" 并改正错误。</div>';
            echo '<form action="index.php?act=mod_counters&amp;mod=add" method="post">';
            echo '<input type="hidden" value="' . $name . '" name="name" />';
            echo '<input type="hidden" value="' . htmlspecialchars($link1) . '" name="link1" />';
            echo '<input type="hidden" value="' . htmlspecialchars($link2) . '" name="link2" />';
            echo '<input type="hidden" value="' . $mode . '" name="mode" />';
            if ($id)
                echo '<input type="hidden" value="' . $id . '" name="id" />';
            echo '<div class="bmenu"><input type="submit" value="保存设置" name="submit" /></div>';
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
                    $link1 = htmlspecialchars($res['link1']);
                    $link2 = htmlspecialchars($res['link2']);
                    $mode = $res['mode'];
                    $switch = 1;
                }
                else {
                    echo '<p><b>错误！</b><br/><a href="counters.php">返回</a></p>';
                    require_once ("../incfiles/end.php");
                    exit;
                }
            }
            echo '<form action="index.php?act=mod_counters&amp;mod=edit" method="post">';
            echo '<div class="phdr"><b>添加计数器</b></div>';
            echo '<div class="menu"><u>标题</u><br /><input type="text" name="name" value="' . $name . '" /></div>';
            echo '<div class="menu"><u>方案-1</u><br /><small>首页代码：</small><br /><textarea rows="3" name="link1">' . $link1 . '</textarea></div>';
            echo '<div class="menu"><u>方案-2</u><br /><small>其他页面代码：</small><br /><textarea rows="3" name="link2">' . $link2 . '</textarea></div>';
            echo '<div class="menu"><u>显示模式</u><p><input type="radio" value="1" ' . ($mode == 0 || $mode == 1 ? 'checked="checked" ' : '') . 'name="mode" />&nbsp;默认<br /><div class="sub">首页显示方案 1，其他页面显示方案-2<br />如果字段 "方案-2" 留空，计数器只在首页显示。</div></p><p><input type="radio" value="2" ' . ($mode == 2 ? 'checked="checked" ' : '') . 'name="mode" />&nbsp;方案-1<br /><input type="radio" value="3" ' . ($mode == 3 ? 'checked="checked" ' : '') . 'name="mode" />&nbsp;方案-2</p></div>';
            echo '<div class="rmenu"><small>注意！<br />请确保输入的代码正确，必须符合以下标准： XML.<br />如果点击按钮 "预览" 后出现错误 XHTML, 请在浏览器中点击 "返回", 回到此表单改正错误。</small></div>';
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
            echo '<p><b>错误！</b><br/>必填项未填写<br /><a href="index.php?act=mod_counters&amp;mod=edit' . ($id ? '&amp;id=' . $id : '') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        if ($id) {
            $req = db_query("SELECT * FROM `cms_counters` WHERE `id` = ?", array ($id));
            if ($req->rowCount() != 1) {
                echo display_error('数据有误');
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
        echo '<div class="gmenu"><p>计数器已成功 ' . ($id ? '修改' : '添加') . '</p></div>';
        break;

    default :
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 计数器管理</div>';
        $req = db_query("SELECT * FROM `cms_counters` ORDER BY `sort` ASC");
        if ($req->rowCount()) {
            while ($res = $req->fetch()) {
                echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                echo '<img src="../images/' . ($res['switch'] == 1 ? 'green' : 'red') . '.gif" width="16" height="16" class="left"/>&nbsp;';
                echo '<a href="index.php?act=mod_counters&amp;mod=view&amp;id=' . $res['id'] . '"><b>' . $res['name'] . '</b></a><br />';
                echo '<div class="sub"><a href="index.php?act=mod_counters&amp;mod=up&amp;id=' . $res['id'] . '">上移</a> | ';
                echo '<a href="index.php?act=mod_counters&amp;mod=down&amp;id=' . $res['id'] . '">下移</a> | ';
                echo '<a href="index.php?act=mod_counters&amp;mod=edit&amp;id=' . $res['id'] . '">改</a> | ';
                echo '<a href="index.php?act=mod_counters&amp;mod=del&amp;id=' . $res['id'] . '">删除</a></div></div>';
                ++$i;
            }
        }
        echo '<div class="phdr"><a href="index.php?act=mod_counters&amp;mod=edit">添加</a></div>';
}

echo '<p>' . ($mod ? '<a href="index.php?act=mod_counters">返回计数器</a><br />' : '') . '<a href="index.php">管理面板</a></p>';

?>