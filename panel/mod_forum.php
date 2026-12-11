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

$set_forum = $datauser['set_forum'] ? unserialize($datauser['set_forum']) : array ();
if (!$set_forum)
    $set_forum = array('farea' => 0, 'upfp' => 0, 'farea_w' => 20, 'farea_h' => 4, 'postclip' => 1, 'postcut' => 2);

switch ($mod) {
    case 'del' :
        if (!$id) {
            echo display_error('数据无效');
            require_once ('../incfiles/end.php');
            exit;
        }
        $req = db_query("SELECT * FROM `forum` WHERE `id` = ? AND (`type` = 'f' OR `type` = 'r') LIMIT 1", array ($id));
        if ($req->rowCount()) {
            $res = $req->fetch();
            echo '<div class="phdr"><b>删除' . ($res['type'] == 'r' ? '版块' : '分区') . '：</b>' . $res['text'] . '</div>';
            $total = db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND (`type` = 'f' OR `type` = 'r' OR `type` = 't')", array ($id))->fetchColumn();
            if ($total) {
                if ($res['type'] == 'f') {
                    if (isset ($_POST['submit'])) {
                        $category = isset ($_POST['category']) ? intval($_POST['category']) : 0;
                        if (!$category || $category == $id) {
                            echo display_error('数据无效');
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        $check = db_query("SELECT COUNT(*) FROM `forum` WHERE `id` = ? AND `type` = 'f' LIMIT 1", array ($category))->fetchColumn();
                        if (!$check) {
                            echo display_error('所选分区无效');
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        $sort = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `type` ='r' ORDER BY `realid` DESC", array ($category))->fetch();
                        $sortnum = !empty ($sort['realid']) && $sort['realid'] > 0 ? $sort['realid'] + 1 : 1;
                        $req_c = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `type` = 'r'", array ($id));
                        while ($res_c = $req_c->fetch()) {
                            db_query("UPDATE `forum` SET `refid` = ?, `realid` = ? WHERE `id` = ? LIMIT 1", array ($category, $sortnum, $res_c['id']));
                            ++$sortnum;
                        }
                        db_query("UPDATE `cms_forum_files` SET `cat` = ? WHERE `cat` = ?", array ($category, $id));
                        db_query("DELETE FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
                        echo '<div class="rmenu"><p><h3>分区已删除</h3>';
                        echo '下属版块和文件已移动至<a href="../forum/index.php?id=' . $category . '">所选分区</a>。';
                        echo '</p></div>';
                    }
                    else {
                        echo '<form action="index.php?act=mod_forum&amp;mod=del&amp;id=' . $id . '" method="POST"><div class="rmenu"><p><h3>注意！</h3>该分区下仍有下属版块。<br />必须先将其移动到其他分区</p><p><h3>选择目标分区</h3><select name="category" size="1">';
                        $req_c = db_query("SELECT * FROM `forum` WHERE `type` = 'f' AND `id` != ? ORDER BY `realid` ASC", array ($id));
                        while ($res_c = $req_c->fetch()) echo '<option value="' . $res_c['id'] . '">' . $res_c['text'] . '</option>';
                        echo '</select><br /><small>所有版块、主题和文件都将移动至所选分区。<br />原分区将被删除</small></p><p><input type="submit" name="submit" value="移动" /></p></div>';
                        if ($rights == 9) {
                            echo '<div class="rmenu"><p><h3>彻底删除</h3>如需删除全部内容，请先删除<a href="index.php?act=mod_forum&amp;mod=cat&amp;id=' . $id . '">下属版块</a>。</p>';
                            echo '</div>';
                        }
                        echo '</form>';
                    }
                }
                else {
                    if (isset ($_POST['submit'])) {
                        $subcat = isset ($_POST['subcat']) ? intval($_POST['subcat']) : 0;
                        if (!$subcat || $subcat == $id) {
                            echo display_error('数据无效');
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        $target = db_query("SELECT `refid` FROM `forum` WHERE `id` = ? AND `type` = 'r' LIMIT 1", array ($subcat))->fetch();
                        if (!$target) {
                            echo display_error('所选版块无效');
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        db_query("UPDATE `forum` SET `refid` = ? WHERE `refid` = ?", array ($subcat, $id));
                        db_query("UPDATE `cms_forum_files` SET `cat` = ?, `subcat` = ? WHERE `subcat` = ?", array ($target['refid'], $subcat, $id));
                        db_query("DELETE FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
                        echo '<div class="rmenu"><p><h3>版块已删除</h3>';
                        echo '下属主题已移动至<a href="../forum/index.php?id=' . $subcat . '">所选版块</a>。';
                        echo '</p></div>';
                    }
                    elseif (isset ($_POST['delete'])) {
                        if ($rights != 9) {
                            echo display_error('无权访问');
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        $req_f = db_query("SELECT * FROM `cms_forum_files` WHERE `subcat` = ?", array ($id));
                        while ($res_f = $req_f->fetch()) {
                            unlink('../forum/files/' . $res_f['filename']);
                        }
                        db_query("DELETE FROM `cms_forum_files` WHERE `subcat` = ?", array ($id));
                        $req_t = db_query("SELECT `id` FROM `forum` WHERE `refid` = ? AND `type` = 't'", array ($id));
                        while ($res_t = $req_t->fetch()) {
                            db_query("DELETE FROM `forum` WHERE `refid` = ?", array ($res_t['id']));
                            db_query("DELETE FROM `forum_vote` WHERE `topic` = ?", array ($res_t['id']));
                            db_query("DELETE FROM `forum_vote_us` WHERE `topic` = ?", array ($res_t['id']));
                            db_query("DELETE FROM `cms_forum_rdm` WHERE `topic_id` = ?", array ($res_t['id']));
                        }
                        db_query("DELETE FROM `forum` WHERE `refid` = ?", array ($id));
                        db_query("DELETE FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
                        db_query("OPTIMIZE TABLE `cms_forum_files` , `cms_forum_rdm` , `forum` , `forum_vote` , `forum_vote_us`");
                        echo '<div class="rmenu"><p>版块及其所有主题和文件均已删除<br /><a href="index.php?act=mod_forum&amp;mod=cat&amp;id=' . $res['refid'] .
                        '">返回所属分区</a></p></div>';
                    }
                    else {
                        echo '<form action="index.php?act=mod_forum&amp;mod=del&amp;id=' . $id . '" method="POST"><div class="rmenu"><p><h3>注意！</h3>该版块下仍有主题。<br />必须先将其移动到其他版块</p><p><h3>选择目标版块</h3>';
                        $cat = isset ($_GET['cat']) ? abs(intval($_GET['cat'])) : 0;
                        $ref = $cat ? $cat : $res['refid'];
                        $req_r = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `id` != ? AND `type` = 'r' ORDER BY `realid` ASC", array ($ref, $id));
                        while ($res_r = $req_r->fetch()) {
                            echo '<input type="radio" name="subcat" value="' . $res_r['id'] . '" />&nbsp;' . $res_r['text'] . '<br />';
                        }
                        echo '</p><p><h3>其他分区</h3><ul>';
                        $req_c = db_query("SELECT * FROM `forum` WHERE `type` = 'f' AND `id` != ? ORDER BY `realid` ASC", array ($ref));
                        while ($res_c = $req_c->fetch()) {
                            echo '<li><a href="index.php?act=mod_forum&amp;mod=del&amp;id=' . $id . '&amp;cat=' . $res_c['id'] . '">' . $res_c['text'] . '</a></li>';
                        }
                        echo '</ul><small>所有主题和文件都将移动至所选版块。<br />原版块将被删除</small></p><p><input type="submit" name="submit" value="移动" /></p></div>';
                        if ($rights == 9) {
                            echo '<div class="rmenu"><p><h3>彻底删除</h3>注意！该版块下的所有数据将被永久删除。';
                            echo '</p><p><input type="submit" name="delete" value="删除" /></p></div>';
                        }
                        echo '</form>';
                    }
                }
            }
            else {
                if (isset ($_POST['submit'])) {
                    db_query("DELETE FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
                    echo '<div class="rmenu"><p>' . ($res['type'] == 'r' ? '版块已删除' : '分区已删除') . '</p></div>';
                }
                else {
                    echo '<div class="rmenu"><p>确定要删除此' . ($res['type'] == 'r' ? '版块' : '分区') . '吗？';
                    echo '</p><p><form action="index.php?act=mod_forum&amp;mod=del&amp;id=' . $id . '" method="POST"><input type="submit" name="submit" value="删除" /></form>';
                    echo '</p></div>';
                }
            }
            echo '<div class="phdr"><a href="index.php?act=mod_forum&amp;mod=cat">返回</a></div>';
        }
        else {
            header('Location: index.php?act=mod_forum&mod=cat');
        }
        break;

    case 'add' :
        if ($id) {
            $req = db_query("SELECT `text` FROM `forum` WHERE `id` = ? AND `type` = 'f' LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res = $req->fetch();
                $cat_name = $res['text'];
            }
            else {
                header('Location: index.php?act=mod_forum&mod=cat');
                exit;
            }
        }
        if (isset ($_POST['submit'])) {
            $name = isset ($_POST['name']) ? check($_POST['name']) : '';
            $desc = isset ($_POST['desc']) ? check($_POST['desc']) : '';
            $error = array();
            if (!$name)
                $error[] = '请输入名称';
            if ($name && (mb_strlen($name) < 2 || mb_strlen($name) > 30))
                $error[] = '名称长度不能少于 2 个字符，且不能超过 30 个字符';
            if ($desc && mb_strlen($desc) < 2)
                $error[] = '描述长度不能少于 2 个字符';
            if (!$error) {
                $req = db_query("SELECT `realid` FROM `forum` WHERE " . ($id ? "`refid` = '$id' AND `type` = 'r'" : "`type` = 'f'") . " ORDER BY `realid` DESC LIMIT 1");
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $sort = $res['realid'] + 1;
                }
                else {
                    $sort = 1;
                }
                db_query("INSERT INTO `forum` SET
                `refid` = ?,
                `type` = ?,
                `text` = ?,
                `soft` = ?,
                `realid` = ?", array ($id ? $id : '', $id ? 'r' : 'f', $name, $desc, $sort));
                header('Location: index.php?act=mod_forum&mod=cat' . ($id ? '&id=' . $id : ''));
            }
            else {
                echo display_error($error);
            }
        }
        else {
            echo '<div class="phdr"><b>添加' . ($id ? '版块' : '分区') . '</b></div>';
            echo '<div class="bmenu">所属分区：' . ($cat_name ?? '') . '</div>';
            echo '<form action="index.php?act=mod_forum&amp;mod=add' . ($id ? '&amp;id=' . $id : '') . '" method="post"><div class="gmenu"><p>';
            echo '<b>名称：</b><br /><input type="text" name="name" /><br /><small>最少 2 个字符，最多 30 个字符</small><br />';
            echo '<b>描述：</b><br /><textarea name="desc" cols="24" rows="4"></textarea><br /><small>最少 2 个字符，最多 500 个字符<br />描述为选填项</small><br />';
            echo '</p><p><input type="submit" value="添加" name="submit" />';
            echo '</p></div></form>';
            echo '<div class="phdr"><a href="index.php?act=mod_forum&amp;mod=cat' . ($id ? '&amp;id=' . $id : '') . '">返回</a></div>';
        }
        break;

    case 'edit' :
        if (!$id) {
            header('Location: index.php?act=mod_forum&mod=cat');
            exit;
        }
        $req = db_query("SELECT * FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
        if ($req->rowCount()) {
            $res = $req->fetch();
            if ($res['type'] == 'f' || $res['type'] == 'r') {
                if (isset ($_POST['submit'])) {
                    $name = isset ($_POST['name']) ? check($_POST['name']) : '';
                    $desc = isset ($_POST['desc']) ? check($_POST['desc']) : '';
                    $category = isset ($_POST['category']) ? intval($_POST['category']) : 0;
                    $error = array();
                    if ($res['type'] == 'r' && !$category)
                        $error[] = '未选择分区';
                    elseif ($res['type'] == 'r' && !db_query("SELECT COUNT(*) FROM `forum` WHERE `id` = ? AND `type` = 'f' LIMIT 1", array ($category))->fetchColumn())
                        $error[] = '所选分区无效';
                    if (!$name)
                        $error[] = '请输入名称';
                    if ($name && (mb_strlen($name) < 2 || mb_strlen($name) > 30))
                        $error[] = '名称长度不能少于 2 个字符，且不能超过 30 个字符';
                    if ($desc && mb_strlen($desc) < 2)
                        $error[] = '描述长度不能少于 2 个字符';
                    if (!$error) {
                        db_query("UPDATE `forum` SET
                            `text` = ?,
                            `soft` = ?
                            WHERE `id` = ? LIMIT 1", array ($name, $desc, $id));
                        if ($res['type'] == 'r' && $category != $res['refid']) {
                            $req_s = db_query("SELECT `realid` FROM `forum` WHERE `refid` = ? AND `type` = 'r' ORDER BY `realid` DESC LIMIT 1", array ($category));
                            $res_s = $req_s->fetch();
                            $sort = ($res_s['realid'] ?? 0) + 1;
                            db_query("UPDATE `forum` SET `refid` = ?, `realid` = ? WHERE `id` = ? LIMIT 1", array ($category, $sort, $id));
                            db_query("UPDATE `cms_forum_files` SET `cat` = ? WHERE `subcat` = ?", array ($category, $id));
                        }
                        header('Location: index.php?act=mod_forum&mod=cat' . ($res['type'] == 'r' ? '&id=' . $res['refid'] : ''));
                    }
                    else {
                        echo display_error($error);
                    }
                }
                else {
                    echo '<div class="phdr"><b>编辑' . ($res['type'] == 'r' ? '版块' : '分区') . '</b></div>';
                    echo '<form action="index.php?act=mod_forum&amp;mod=edit&amp;id=' . $id . '" method="post"><div class="gmenu"><p>';
                    echo '<b>名称：</b><br /><input type="text" name="name" value="' . $res['text'] . '"/><br /><small>最少 2 个字符，最多 30 个字符</small><br />';
                    echo '<b>描述：</b><br /><textarea name="desc" cols="24" rows="4">' . str_replace('<br />', "\r\n", $res['soft']) .
                    '</textarea><br /><small>最少 2 个字符，最多 500 个字符<br />描述为选填项</small><br />';
                    if ($res['type'] == 'r') {
                        echo '</p><p><b>分区：</b><br /><select name="category" size="1">';
                        $req_c = db_query("SELECT * FROM `forum` WHERE `type` = 'f' ORDER BY `realid` ASC");
                        while ($res_c = $req_c->fetch()) {
                            echo '<option value="' . $res_c['id'] . '"' . ($res_c['id'] == $res['refid'] ? ' selected="selected"' : '') . '>' . $res_c['text'] . '</option>';
                        }
                        echo '</select>';
                    }
                    echo '</p><p><input type="submit" value="保存" name="submit" />';
                    echo '</p></div></form>';
                    echo '<div class="phdr"><a href="index.php?act=mod_forum&amp;mod=cat' . ($res['type'] == 'r' ? '&amp;id=' . $res['refid'] : '') . '">返回</a></div>';
                }
            }
            else {
                header('Location: index.php?act=mod_forum&mod=cat');
            }
        }
        else {
            header('Location: index.php?act=mod_forum&mod=cat');
        }
        break;

    case 'up' :
        $res1 = false;
        if ($id && csrf_check()) {
            $req = db_query("SELECT * FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res1 = $req->fetch();
                $sort = $res1['realid'];
                if ($res1['type'] == 'r')
                    $req = db_query("SELECT * FROM `forum` WHERE `type` = 'r' AND `refid` = ? AND `realid` < ? ORDER BY `realid` DESC LIMIT 1", array ($res1['refid'], $sort));
                else
                    $req = db_query("SELECT * FROM `forum` WHERE `type` = 'f' AND `realid` < ? ORDER BY `realid` DESC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['realid'];
                    db_query("UPDATE `forum` SET `realid` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `forum` SET `realid` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_forum&mod=cat' . ($res1 && $res1['type'] == 'r' ? '&id=' . $res1['refid'] : ''));
        break;

    case 'down' :
        $res1 = false;
        if ($id && csrf_check()) {
            $req = db_query("SELECT * FROM `forum` WHERE `id` = ? LIMIT 1", array ($id));
            if ($req->rowCount()) {
                $res1 = $req->fetch();
                $sort = $res1['realid'];
                if ($res1['type'] == 'r')
                    $req = db_query("SELECT * FROM `forum` WHERE `type` = 'r' AND `refid` = ? AND `realid` > ? ORDER BY `realid` ASC LIMIT 1", array ($res1['refid'], $sort));
                else
                    $req = db_query("SELECT * FROM `forum` WHERE `type` = 'f' AND `realid` > ? ORDER BY `realid` ASC LIMIT 1", array ($sort));
                if ($req->rowCount()) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $sort2 = $res['realid'];
                    db_query("UPDATE `forum` SET `realid` = ? WHERE `id` = ?", array ($sort2, $id));
                    db_query("UPDATE `forum` SET `realid` = ? WHERE `id` = ?", array ($sort, $id2));
                }
            }
        }
        header('Location: index.php?act=mod_forum&mod=cat' . ($res1 && $res1['type'] == 'r' ? '&id=' . $res1['refid'] : ''));
        break;

    case 'cat' :
        echo '<div class="phdr"><a href="index.php?act=mod_forum"><b>论坛管理</b></a> | 论坛结构</div>';
        if ($id) {
            $req = db_query("SELECT `text` FROM `forum` WHERE `id` = ? AND `type` = 'f' LIMIT 1", array ($id));
            $res = $req->fetch();
            echo '<div class="bmenu"><b>' . $res['text'] . '</b> | 版块列表</div>';
            $req = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `type` = 'r' ORDER BY `realid` ASC", array ($id));
            if ($req->rowCount()) {
                $i = 0;
                while ($res = $req->fetch()) {
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    echo '<b>' . $res['text'] . '</b>';
                    echo '&nbsp;<a href="../forum/index.php?id=' . $res['id'] . '">&gt;&gt;</a>';
                    if (!empty ($res['soft']))
                        echo '<br /><span class="gray"><small>' . $res['soft'] . '</small></span><br />';
                    echo '<div class="sub"><a href="index.php?act=mod_forum&amp;mod=up&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">上移</a> | <a href="index.php?act=mod_forum&amp;mod=down&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() .
                    '">下移</a> | <a href="index.php?act=mod_forum&amp;mod=edit&amp;id=' . $res['id'] . '">编辑</a> | <a href="index.php?act=mod_forum&amp;mod=del&amp;id=' . $res['id'] . '">删除</a></div></div>';
                    ++$i;
                }
            }
            else {
                echo '<div class="menu"><p>版块列表为空</p></div>';
            }
        }
        else {
            echo '<div class="bmenu">分区列表</div>';
            $req = db_query("SELECT * FROM `forum` WHERE `type` = 'f' ORDER BY `realid` ASC");
            $i = 0;
            while ($res = $req->fetch()) {
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                echo '<a href="index.php?act=mod_forum&amp;mod=cat&amp;id=' . $res['id'] . '"><b>' . $res['text'] . '</b></a> ';
                echo '(' . db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'r' AND `refid` = ?", array ($res['id']))->fetchColumn() . ')';
                echo '&nbsp;<a href="../forum/index.php?id=' . $res['id'] . '">&gt;&gt;</a>';
                if (!empty ($res['soft']))
                    echo '<br /><span class="gray"><small>' . $res['soft'] . '</small></span><br />';
                echo '<div class="sub"><a href="index.php?act=mod_forum&amp;mod=up&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() . '">上移</a> | <a href="index.php?act=mod_forum&amp;mod=down&amp;id=' . $res['id'] . '&amp;token=' . csrf_token() .
                '">下移</a> | <a href="index.php?act=mod_forum&amp;mod=edit&amp;id=' . $res['id'] . '">编辑</a> | <a href="index.php?act=mod_forum&amp;mod=del&amp;id=' . $res['id'] . '">删除</a></div></div>';
                ++$i;
            }
        }
        echo '<div class="gmenu"><form action="index.php?act=mod_forum&amp;mod=add' . ($id ? '&amp;id=' . $id : '') . '" method="post"><input type="submit" value="添加" /></form></div>';
        echo '<div class="phdr">' . ($mod == 'cat' && $id ? '<a href="index.php?act=mod_forum&amp;mod=cat">返回分区列表</a>' : '<a href="index.php?act=mod_forum">论坛管理</a>') . '</div>';
        break;

    case 'htopics' :
        echo '<div class="phdr"><a href="index.php?act=mod_forum"><b>论坛管理</b></a> | 隐藏主题</div>';
        $sort = '';
        $link = '';
        if (isset ($_GET['usort'])) {
            $sort = " AND `forum`.`user_id` = '" . abs(intval($_GET['usort'])) . "'";
            $link = '&amp;usort=' . abs(intval($_GET['usort']));
            echo '<div class="bmenu">按作者筛选 [<a href="index.php?act=mod_forum&amp;mod=htopics">取消</a>]</div>';
        }
        if (isset ($_GET['rsort'])) {
            $sort = " AND `forum`.`refid` = '" . abs(intval($_GET['rsort'])) . "'";
            $link = '&amp;rsort=' . abs(intval($_GET['rsort']));
            echo '<div class="bmenu">按版块筛选 [<a href="index.php?act=mod_forum&amp;mod=htopics">取消</a>]</div>';
        }
        if (isset ($_POST['deltopic'])) {
            if ($rights != 9) {
                echo display_error('无权访问');
                require_once ('../incfiles/end.php');
                exit;
            }
            $req = db_query("SELECT `id` FROM `forum` WHERE `type` = 't' AND `close` = '1' " . $sort);
            while ($res = $req->fetch()) {
                $req_f = db_query("SELECT * FROM `cms_forum_files` WHERE `topic` = ?", array ($res['id']));
                if ($req_f->rowCount()) {
                    while ($res_f = $req_f->fetch()) {
                        unlink('../forum/files/' . $res_f['filename']);
                    }
                    db_query("DELETE FROM `cms_forum_files` WHERE `topic` = ?", array ($res['id']));
                }
                db_query("DELETE FROM `forum` WHERE `type` = 'm' AND `refid` = ?", array ($res['id']));
                db_query("DELETE FROM `forum_vote` WHERE `topic` = ?", array ($res['id']));
                db_query("DELETE FROM `forum_vote_us` WHERE `topic` = ?", array ($res['id']));
                db_query("DELETE FROM `cms_forum_rdm` WHERE `topic_id` = ?", array ($res['id']));
            }
            $req = db_query("DELETE FROM `forum` WHERE `type` = 't' AND `close` = '1' " . $sort);
            header('Location: index.php?act=mod_forum&mod=htopics');
        }
        else {
            $total = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 't' AND `close` = '1' " . $sort)->fetchColumn();
            $req = db_query("SELECT `forum`.*, `forum`.`id` AS `fid`, `forum`.`user_id` AS `id`, `forum`.`from` AS `name`, `forum`.`soft` AS `browser`, `users`.`rights`, `users`.`lastdate`, `users`.`sex`, `users`.`status`, `users`.`datereg`
            FROM `forum` LEFT JOIN `users` ON `forum`.`user_id` = `users`.`id`
            WHERE `forum`.`type` = 't' AND `forum`.`close` = '1' " . $sort . " ORDER BY `forum`.`id` DESC LIMIT " . $start . ", " . $kmess);
            if ($req->rowCount()) {
                $i = 0;
                while ($res = $req->fetch()) {
                    $subcat = db_query("SELECT * FROM `forum` WHERE `id` = ? LIMIT 1", array ($res['refid']))->fetch();
                    $cat = db_query("SELECT * FROM `forum` WHERE `id` = ? LIMIT 1", array ($subcat['refid']))->fetch();
                    $ttime = '<span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span>';
                    $text = '<a href="../forum/index.php?id=' . $res['fid'] . '"><b>' . $res['text'] . '</b></a>';
                    $text .= '<br /><small><a href="../forum/index.php?id=' . $cat['id'] . '">' . $cat['text'] . '</a> / <a href="../forum/index.php?id=' . $subcat['id'] . '">' . $subcat['text'] . '</a></small>';
                    $subtext = '<span class="gray"><u>筛选</u>：</span> ';
                    $subtext .= '<a href="index.php?act=mod_forum&amp;mod=htopics&amp;rsort=' . $res['refid'] . '">按版块</a> | ';
                    $subtext .= '<a href="index.php?act=mod_forum&amp;mod=htopics&amp;usort=' . $res['user_id'] . '">按作者</a>';
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    echo show_user($res, 0, 0, $ttime, $text, $subtext);
                    echo '</div>';
                    ++$i;
                }
                if ($rights == 9)
                    echo '<form action="index.php?act=mod_forum&amp;mod=htopics' . $link . '" method="POST"><div class="rmenu"><input type="submit" name="deltopic" value="全部删除" /></div></form>';
            }
            else {
                echo '<div class="menu"><p>暂无隐藏主题</p></div>';
            }
            echo '<div class="phdr">总计：' . $total . '</div>';
            if ($total > $kmess) {
                echo '<p>' . pagenav('index.php?act=mod_forum&amp;mod=htopics' . $link . '&amp;', $start, $total, $kmess) . '</p>';
                echo '<p><form action="index.php?act=mod_forum&amp;mod=htopics' . $link . '" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
            }
        }
        break;

    case 'hposts' :
        echo '<div class="phdr"><a href="index.php?act=mod_forum"><b>论坛管理</b></a> | 隐藏帖子</div>';
        $sort = '';
        $link = '';
        if (isset ($_GET['tsort'])) {
            $sort = " AND `forum`.`refid` = '" . abs(intval($_GET['tsort'])) . "'";
            $link = '&amp;tsort=' . abs(intval($_GET['tsort']));
            echo '<div class="bmenu">按主题筛选 [<a href="index.php?act=mod_forum&amp;mod=hposts">取消</a>]</div>';
        }
        elseif (isset ($_GET['usort'])) {
            $sort = " AND `forum`.`user_id` = '" . abs(intval($_GET['usort'])) . "'";
            $link = '&amp;usort=' . abs(intval($_GET['usort']));
            echo '<div class="bmenu">按作者筛选 [<a href="index.php?act=mod_forum&amp;mod=hposts">取消</a>]</div>';
        }
        if (isset ($_POST['delpost'])) {
            if ($rights != 9) {
                echo display_error('无权访问');
                require_once ('../incfiles/end.php');
                exit;
            }
            $req = db_query("SELECT `id` FROM `forum` WHERE `type` = 'm' AND `close` = '1' " . $sort);
            while ($res = $req->fetch()) {
                $req_f = db_query("SELECT * FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($res['id']));
                if ($req_f->rowCount()) {
                    $res_f = $req_f->fetch();
                    unlink('../forum/files/' . $res_f['filename']);
                    db_query("DELETE FROM `cms_forum_files` WHERE `post` = ? LIMIT 1", array ($res['id']));
                }
            }
            db_query("DELETE FROM `forum` WHERE `type` = 'm' AND `close` = '1' " . $sort);
            header('Location: index.php?act=mod_forum&mod=hposts');
        }
        else {
            $total = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'm' AND `close` = '1' " . $sort)->fetchColumn();
            $req = db_query("SELECT `forum`.*, `forum`.`id` AS `fid`, `forum`.`user_id` AS `id`, `forum`.`from` AS `name`, `forum`.`soft` AS `browser`, `users`.`rights`, `users`.`lastdate`, `users`.`sex`, `users`.`status`, `users`.`datereg`
            FROM `forum` LEFT JOIN `users` ON `forum`.`user_id` = `users`.`id`
            WHERE `forum`.`type` = 'm' AND `forum`.`close` = '1' " . $sort . " ORDER BY `forum`.`id` DESC LIMIT " . $start . ", " . $kmess);
            if ($req->rowCount()) {
                $i = 0;
                while ($res = $req->fetch()) {
                    $res['ip'] = ip_hex($res['ip']) ?: '';
                    $posttime = ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span>';
                    $page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">=" : "<=") . " ?", array ($res['refid'], $res['fid']))->fetchColumn() / $kmess);
                    $text = mb_substr($res['text'], 0, 500);
                    $text = checkout($text, 1, 0);
                    $text = preg_replace('#\[c\](.*?)\[/c\]#si', '<div class="quote">\1</div>', $text);
                    $theme = db_query("SELECT `id`, `text` FROM `forum` WHERE `id` = ? LIMIT 1", array ($res['refid']))->fetch();
                    $text = '<b>' . $theme['text'] . '</b> <a href="../forum/index.php?id=' . $theme['id'] . '&amp;page=' . $page . '">&gt;&gt;</a><br />' . $text;
                    $subtext = '<span class="gray"><u>筛选</u>：</span> ';
                    $subtext .= '<a href="index.php?act=mod_forum&amp;mod=hposts&amp;tsort=' . $theme['id'] . '">按主题</a> | ';
                    $subtext .= '<a href="index.php?act=mod_forum&amp;mod=hposts&amp;usort=' . $res['user_id'] . '">按作者</a>';
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    echo show_user($res, 0, 2, $posttime, $text, $subtext);
                    echo '</div>';
                    ++$i;
                }
                if ($rights == 9)
                    echo '<form action="index.php?act=mod_forum&amp;mod=hposts' . $link . '" method="POST"><div class="rmenu"><input type="submit" name="delpost" value="全部删除" /></div></form>';
            }
            else {
                echo '<div class="menu"><p>暂无隐藏帖子</p></div>';
            }
            echo '<div class="phdr">总计：' . $total . '</div>';
            if ($total > $kmess) {
                echo '<p>' . pagenav('index.php?act=mod_forum&amp;mod=hposts' . $link . '&amp;', $start, $total, $kmess) . '</p>';
                echo '<p><form action="index.php?act=mod_forum&amp;mod=hposts' . $link . '" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
            }
        }
        break;

    case 'moders' :
        if (isset ($_POST['submit'])) {
            if (!$id) {
                echo "错误！<br/><a href='index.php?act=mod_forum'>返回论坛管理</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            if (isset ($_POST['moder'])) {
                $q = db_query("select * from `forum` where type='a' and refid=?", array ($id));
                while ($q1 = $q->fetch()) {
                    if (!in_array($q1['from'], $_POST['moder'])) {
                        db_query("delete from `forum` where `id`=?", array ($q1['id']));
                    }
                }
                foreach ($_POST['moder'] as $v) {
                    $q2 = db_query("select * from `forum` where type='a' and `from`=? and refid=?", array ($v, $id));
                    $q3 = $q2->rowCount();
                    if ($q3 == 0) {
                        db_query("INSERT INTO `forum` SET
						`refid`=?,
						`type`='a',
						`from`=?", array ($id, check($v)));
                    }
                }
            }
            else {
                $q = db_query("select * from `forum` where type='a' and refid=?", array ($id));
                while ($q1 = $q->fetch()) {
                    db_query("delete from `forum` where `id`=?", array ($q1['id']));
                }
            }
            header("Location: index.php?act=mod_forum&mod=moders&id=$id");
        }
        else {
            if (!empty ($_GET['id'])) {
                $typ = db_query("select * from `forum` where id=?", array ($id));
                $ms = $typ->fetch();
                if (($ms['type'] ?? null) != "f") {
                    echo "错误！<br/><a href='index.php?act=mod_forum'>返回论坛管理</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                echo '<div class="phdr"><b>分配版主</b> — 分区：'.$ms['text'].'</div>';
                echo '<form action="index.php?act=mod_forum&amp;mod=moders&amp;id=' . $id . '" method="post">';
                $q = db_query("SELECT * FROM `users` WHERE `rights` = '3'");
                $i = 0;
                while ($q1 = $q->fetch()) {
                    $q2 = db_query("SELECT * FROM `forum` WHERE `type` = 'a' AND `from` = ? and `refid` = ?", array ($q1['name'], $id));
                    $q3 = $q2->rowCount();
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    if ($q3 == 0) {
                        echo "<input type='checkbox' name='moder[]' value='" . $q1['name'] . "'/>$q1[name]";
                    }
                    else {
                        echo "<input type='checkbox' name='moder[]' value='" . $q1['name'] . "' checked='checked'/>$q1[name]";
                    }
                    echo '</div>';
                    ++$i;
                }
                echo '<div class="gmenu"><input type="submit" name="submit" value="保存"/></div></form>';
                echo '<div class="phdr"><a href="index.php?act=mod_forum&amp;mod=moders">选择分区</a></div>';
            }
            else {
                echo '<div class="phdr"><a href="index.php?act=mod_forum"><b>论坛管理</b></a> | 版主</div>';
                echo '<div class="bmenu">请选择分区</div>';
                $q = db_query("select * from `forum` where type='f' order by realid");
                $i = 0;
                while ($q1 = $q->fetch()) {
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    echo '<a href="index.php?act=mod_forum&amp;mod=moders&amp;id=' . $q1['id'] . '">' . $q1['text'] . '</a></div>';
                    ++$i;
                }
            echo '<div class="phdr"><a href="index.php?act=mod_forum">论坛管理</a></div>';
            }
        }
        break;

    default :
        $total_cat = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'f'")->fetchColumn();
        $total_sub = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'r'")->fetchColumn();
        $total_thm = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 't'")->fetchColumn();
        $total_thm_del = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 't' AND `close` = '1'")->fetchColumn();
        $total_msg = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'm'")->fetchColumn();
        $total_msg_del = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'm' AND `close` = '1'")->fetchColumn();
        $total_files = db_query("SELECT COUNT(*) FROM `cms_forum_files`")->fetchColumn();
        $total_votes = db_query("SELECT COUNT(*) FROM `forum_vote` WHERE `type` = '1'")->fetchColumn();
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 论坛管理</div>';
        echo '<div class="gmenu"><p><h3><img src="../images/rate.gif" width="16" height="16" class="left" />&nbsp;统计数据</h3><ul>';
        echo '<li>分区：&nbsp;' . $total_cat . '</li>';
        echo '<li>版块：&nbsp;' . $total_sub . '</li>';
        echo '<li>主题：&nbsp;' . $total_thm . '&nbsp;/&nbsp;<span class="red">' . $total_thm_del . '</span></li>';
        echo '<li>帖子：&nbsp;' . $total_msg . '&nbsp;/&nbsp;<span class="red">' . $total_msg_del . '</span></li>';
        echo '<li>附件：&nbsp;' . $total_files . '</li>';
        echo '<li>投票：&nbsp;' . $total_votes . '</li>';
        echo '</ul></p></div>';
        echo '<div class="menu"><p><h3><img src="../images/settings.png" width="16" height="16" class="left" />&nbsp;管理操作</h3><ul>';
        echo '<li><a href="index.php?act=mod_forum&amp;mod=cat"><b>论坛结构</b></a></li>';
        echo '<li><a href="index.php?act=mod_forum&amp;mod=hposts">隐藏帖子</a> (' . $total_msg_del . ')</li>';
        echo '<li><a href="index.php?act=mod_forum&amp;mod=htopics">隐藏主题</a> (' . $total_thm_del . ')</li>';
        echo '<li><a href="index.php?act=mod_forum&amp;mod=moders">版主</a></li>';
        echo '</ul></p></div>';
        echo '<div class="phdr"><a href="../forum/index.php">进入论坛</a></div>';
}

echo '<p><a href="index.php">管理面板</a></p>';

?>