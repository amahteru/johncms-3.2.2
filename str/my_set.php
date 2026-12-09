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

define('_IN_JOHNCMS', 1);

$headmod = 'userset';
$textl = '我的设置';
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

if (!$user_id) {
    echo display_error('仅限登录用户访问');
    require_once ('../incfiles/end.php');
    exit;
}

switch ($act) {
    case 'forum' :
        $set_forum = empty($datauser['set_forum']) ? array() : (@unserialize($datauser['set_forum']) ?: array());
        echo '<div class="phdr"><b>论坛设置</b></div>';
        echo '<div class="bmenu"><small>这些设置将影响论坛内容的显示方式</small></div>';
        if (isset ($_POST['submit'])) {
            $set_forum['farea'] = isset ($_POST['farea']) ? 1 : 0;
            $set_forum['upfp'] = isset ($_POST['upfp']) ? 1 : 0;
            $set_forum['farea_w'] = isset ($_POST['farea_w']) ? intval($_POST['farea_w']) : 20;
            $set_forum['farea_h'] = isset ($_POST['farea_h']) ? intval($_POST['farea_h']) : 2;
            $set_forum['postclip'] = isset ($_POST['postclip']) ? intval($_POST['postclip']) : 1;
            $set_forum['postcut'] = isset ($_POST['postcut']) ? intval($_POST['postcut']) : 1;
            if ($set_forum['postclip'] < 0 || $set_forum['postclip'] > 2)
                $set_forum['postclip'] = 1;
            if ($set_forum['postcut'] < 0 || $set_forum['postcut'] > 3)
                $set_forum['postcut'] = 1;
            if ($set_forum['farea_w'] < 10)
                $set_forum['farea_w'] = 10;
            elseif ($set_forum['farea_w'] > 80)
                $set_forum['farea_w'] = 80;
            if ($set_forum['farea_h'] < 1)
                $set_forum['farea_h'] = 1;
            elseif ($set_forum['farea_h'] > 9)
                $set_forum['farea_h'] = 9;
            db_query("UPDATE `users` SET `set_forum` = ? WHERE `id` = ? LIMIT 1", array (serialize($set_forum), $user_id));
            echo '<div class="rmenu">设置已保存</div>';
        }
        if ((isset ($_GET['reset']) && csrf_check()) || empty ($set_forum)) {
            $set_forum = array();
            $set_forum['farea'] = 0;
            $set_forum['upfp'] = 0;
            $set_forum['farea_w'] = 20;
            $set_forum['farea_h'] = 4;
            $set_forum['postclip'] = 1;
            $set_forum['postcut'] = 2;
            db_query("UPDATE `users` SET `set_forum` = ? WHERE `id` = ? LIMIT 1", array (serialize($set_forum), $user_id));
            echo '<div class="rmenu">已恢复默认设置</div>';
        }
        echo '<form action="my_set.php?act=forum" method="post"><div class="menu"><p><h3>基本设置</h3>';
        echo '<input name="upfp" type="checkbox" value="1" ' . ($set_forum['upfp'] ? 'checked="checked"' : '') . ' />&nbsp;倒序排列帖子<br/>';
        echo '</p><p><h3>发帖输入框</h3>';
        echo '<input type="text" name="farea_w" size="2" maxlength="2" value="' . $set_forum['farea_w'] . '"/> 输入框宽度（10-80）<br />';
        echo '<input type="text" name="farea_h" size="2" maxlength="1" value="' . $set_forum['farea_h'] . '"/> 输入框高度（1-9）<br />';
        echo '<input name="farea" type="checkbox" value="1" ' . ($set_forum['farea'] ? 'checked="checked"' : '') . ' />&nbsp;启用快捷输入框<br/>';
        echo '</p><p><h3>置顶首楼帖子</h3>';
        echo '<input type="radio" value="2" name="postclip" ' . ($set_forum['postclip'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;始终置顶<br />';
        echo '<input type="radio" value="1" name="postclip" ' . ($set_forum['postclip'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;仅在未读主题中<br />';
        echo '<input type="radio" value="0" name="postclip" ' . (!$set_forum['postclip'] ? 'checked="checked"' : '') . '/>&nbsp;从不置顶';
        echo '</p><p><h3>长帖折叠</h3>';
        echo '<input type="radio" value="1" name="postcut" ' . ($set_forum['postcut'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;500 字符<br />';
        echo '<input type="radio" value="2" name="postcut" ' . ($set_forum['postcut'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;1000 字符<br />';
        echo '<input type="radio" value="3" name="postcut" ' . ($set_forum['postcut'] == 3 ? 'checked="checked"' : '') . '/>&nbsp;3000 字符<br />';
        echo '<input type="radio" value="0" name="postcut" ' . (!$set_forum['postcut'] ? 'checked="checked"' : '') . '/>&nbsp;不折叠<br />';
        echo '</p><p><input type="submit" name="submit" value="保存"/></p></div></form>';
        echo '<div class="phdr"><a href="my_set.php?act=forum&amp;reset&amp;token=' . csrf_token() . '">重置设置</a></div>';
        echo '<p><a href="../forum">返回论坛</a><br /><a href="../index.php?act=cab">个人中心</a></p>';
        break;

    case 'chat' :
        $mood = array("平静", "精神抖擞", "极佳", "开心", "沮丧", "天使般", "暴躁", "惊讶", "愤怒", "生气",
        "困倦", "恼火", "无聊", "兴奋", "阴郁", "沉思", "忙碌", "傲慢", "冷漠", "害羞", "酷炫",
        "恶魔般", "爱发牢骚", "幸福", "火热", "恋爱中", "纯真", "充满灵感", "孤独", "隐蔽", "若有所思",
        "迷幻", "放松", "难过", "害怕", "震惊", "震撼", "狡黠", "疲惫", "精疲力竭");
        $set_chat = empty($datauser['set_chat']) ? array() : (@unserialize($datauser['set_chat']) ?: array());
        echo '<div class="phdr"><b>聊天室设置</b></div>';
        echo '<div class="bmenu"><small>个性化聊天室显示设置</small></div>';
        if (isset ($_POST['submit'])) {
            $set_chat['refresh'] = isset ($_POST['refresh']) ? intval($_POST['refresh']) : 20;
            $set_chat['chmes'] = isset ($_POST['chmes']) ? intval($_POST['chmes']) : 10;
            $set_chat['carea'] = isset ($_POST['carea']) ? 1 : 0;
            $set_chat['carea_w'] = isset ($_POST['carea_w']) ? intval($_POST['carea_w']) : 20;
            $set_chat['carea_h'] = isset ($_POST['carea_h']) ? intval($_POST['carea_h']) : 2;
            $set_chat['mood'] = (isset ($_POST['mood']) && in_array(trim($_POST['mood']), $mood)) ? trim($_POST['mood']) : '平静';
            $mood_adm = isset ($_POST['mood_adm']) ? check(mb_substr(trim($_POST['mood_adm']), 0, 30)) : '';
            if ($set_chat['refresh'] < 10)
                $set_chat['refresh'] = 10;
            elseif ($set_chat['refresh'] > 99)
                $set_chat['refresh'] = 99;
            if ($set_chat['chmes'] < 5)
                $set_chat['chmes'] = 5;
            elseif ($set_chat['chmes'] > 40)
                $set_chat['chmes'] = 40;
            if ($set_chat['carea_w'] < 10)
                $set_chat['carea_w'] = 10;
            elseif ($set_chat['carea_w'] > 80)
                $set_chat['carea_w'] = 80;
            if ($set_chat['carea_h'] < 1)
                $set_chat['carea_h'] = 1;
            elseif ($set_chat['carea_h'] > 9)
                $set_chat['carea_h'] = 9;
            if ($rights >= 7 && !empty ($mood_adm))
                $set_chat['mood'] = $mood_adm;
            db_query("UPDATE `users` SET `set_chat` = ? WHERE `id` = ? LIMIT 1", array (serialize($set_chat), $user_id));
            echo '<div class="rmenu">设置已保存</div>';
        }
        if ((isset ($_GET['reset']) && csrf_check()) || empty ($set_chat)) {
            $set_chat = array();
            $set_chat['refresh'] = 20;
            $set_chat['chmes'] = 10;
            $set_chat['carea'] = 0;
            $set_chat['carea_w'] = 20;
            $set_chat['carea_h'] = 2;
            $set_chat['mood'] = '平静';
            db_query("UPDATE `users` SET `set_chat` = ? WHERE `id` = ? LIMIT 1", array (serialize($set_chat), $user_id));
            echo '<div class="rmenu">已恢复默认设置</div>';
        }
        echo '<form action="my_set.php?act=chat" method="post"><div class="menu"><p><h3>基本设置</h3>';
        echo '<input type="text" name="refresh" size="2" maxlength="2" value="' . $set_chat['refresh'] . '"/> 刷新间隔（10-99 秒）<br />';
        echo '<input type="text" name="chmes" size="2" maxlength="2" value="' . $set_chat['chmes'] . '"/> 每页消息数（5-40）<br />';
        echo '</p><p><h3>消息输入框</h3>';
        echo '<input type="text" name="carea_w" size="2" maxlength="2" value="' . $set_chat['carea_w'] . '"/> 输入框宽度（10-80）<br />';
        echo '<input type="text" name="carea_h" size="2" maxlength="1" value="' . $set_chat['carea_h'] . '"/> 输入框高度（1-9）<br />';
        echo '<input name="carea" type="checkbox" value="1" ' . ($set_chat['carea'] ? 'checked="checked"' : '') . ' />&nbsp;启用快捷输入框<br />';
        echo '</p><p><h3>当前心情</h3>';
        echo '';
        echo '选择心情：<br/><select name="mood">';
        foreach ($mood as $val) {
            echo '<option' . ($set_chat['mood'] == $val ? ' selected="selected">' : '>') . $val . '</option>';
        }
        echo '</select><br/>';
        if ($rights >= 7)
            echo '或自定义心情：<br/><input type="text" name="mood_adm" value="' . (in_array($set_chat['mood'], $mood) ? '' : $set_chat['mood']) . '"/><br/>';
        echo '</p><p><input type="submit" name="submit" value="保存"/></p></div></form>';
        echo '<div class="phdr"><a href="my_set.php?act=chat&amp;reset&amp;token=' . csrf_token() . '">重置设置</a></div>';
        echo '<p><a href="../chat">返回聊天室</a><br /><a href="../index.php?act=cab">个人中心</a></p>';
        break;

    default :
        $set_user = empty($datauser['set_user']) ? array() : (@unserialize($datauser['set_user']) ?: array());
        echo '<div class="phdr"><b>通用设置</b></div>';
        echo '<div class="bmenu"><small>这些设置将作用于整个网站及其所有模块</small></div>';
        if (isset ($_POST['submit'])) {
            $set_user['sdvig'] = isset ($_POST['sdvig']) ? intval($_POST['sdvig']) : 0;
            $set_user['avatar'] = isset ($_POST['avatar']) ? 1 : 0;
            $set_user['smileys'] = isset ($_POST['smileys']) ? 1 : 0;
            $set_user['digest'] = isset ($_POST['digest']) ? 1 : 0;
            $set_user['kmess'] = isset ($_POST['kmess']) ? intval($_POST['kmess']) : 10;
            $set_user['quick_go'] = isset ($_POST['quick_go']) ? 1 : 0;
            $set_user['gzip'] = isset ($_POST['gzip']) ? 1 : 0;
            $set_user['online'] = isset ($_POST['online']) ? 1 : 0;
            $set_user['movings'] = isset ($_POST['movings']) ? 1 : 0;
            if ($set_user['sdvig'] < - 12)
                $set_user['sdvig'] = - 12;
            elseif ($set_user['sdvig'] > 12)
                $set_user['sdvig'] = 12;
            if ($set_user['kmess'] < 5)
                $set_user['kmess'] = 5;
            elseif ($set_user['kmess'] > 99)
                $set_user['kmess'] = 99;
            $set_user['skin'] = isset ($_POST['skin']) ? check(trim($_POST['skin'])) : 'default';
            $arr = array();
            $dir = opendir('../theme');
            while ($skindef = readdir($dir)) {
                if (($skindef != '.') && ($skindef != '..') && ($skindef != '.svn'))
                    $arr[] = str_replace('.css', '', $skindef);
            }
            closedir($dir);
            if (!in_array($set_user['skin'], $arr))
                $set_user['skin'] = 'default';
            db_query("UPDATE `users` SET `set_user` = ? WHERE `id` = ? LIMIT 1", array (serialize($set_user), $user_id));
            echo '<div class="rmenu">设置已保存</div>';
        }
        if ((isset ($_GET['reset']) && csrf_check()) || empty ($set_user)) {
            $set_user = array();
            $set_user['avatar'] = 1;
            $set_user['smileys'] = 1;
            $set_user['quick_go'] = 1;
            $set_user['gzip'] = 1;
            $set_user['online'] = 1;
            $set_user['movings'] = 1;
            $set_user['digest'] = 1;
            $set_user['sdvig'] = 0;
            $set_user['kmess'] = 10;
            $set_user['skin'] = 'default';
            db_query("UPDATE `users` SET `set_user` = ? WHERE `id` = ? LIMIT 1", array (serialize($set_user), $user_id));
            echo '<div class="rmenu">已恢复默认设置</div>';
        }
        echo '<form action="my_set.php" method="post" ><div class="menu"><p><h3>时间设置</h3>';
        echo '<input type="text" name="sdvig" size="2" maxlength="2" value="' . $set_user['sdvig'] . '"/> 时区偏移（±12 小时）<br />';
        echo '<span style="font-weight:bold; background-color:#CCC">' . date("H:i", $realtime + $set_user['sdvig'] * 3600) . '</span> 系统时间';
        echo '</p><p><h3>系统功能</h3>';
        echo '<input name="avatar" type="checkbox" value="1" ' . ($set_user['avatar'] ? 'checked="checked"' : '') . ' />&nbsp;头像<br/>';
        echo '<input name="smileys" type="checkbox" value="1" ' . ($set_user['smileys'] ? 'checked="checked"' : '') . ' />&nbsp;表情<br/>';
        echo '<input name="digest" type="checkbox" value="1" ' . ($set_user['digest'] ? 'checked="checked"' : '') . ' />&nbsp;动态摘要';
        echo '</p><p><h3>界面外观</h3>';
        echo '<input type="text" name="kmess" size="2" maxlength="2" value="' . $set_user['kmess'] . '"/> 每页显示条数（5-99）<br />';
        echo '<input name="quick_go" type="checkbox" value="1" ' . ($set_user['quick_go'] ? 'checked="checked"' : '') . ' />&nbsp;快捷跳转菜单<br />';
        echo '<input name="gzip" type="checkbox" value="1" ' . ($set_user['gzip'] ? 'checked="checked"' : '') . ' />&nbsp;页面压缩率<br />';
        echo '<input name="online" type="checkbox" value="1" ' . ($set_user['online'] ? 'checked="checked"' : '') . ' />&nbsp;在线时长<br />';
        echo '<input name="movings" type="checkbox" value="1" ' . ($set_user['movings'] ? 'checked="checked"' : '') . ' />&nbsp;页面跳转计数';
        echo '</p><p><h3>界面主题</h3><select name="skin">';
        $dir = opendir('../theme');
        while ($skindef = readdir($dir)) {
            if (($skindef != '.') && ($skindef != '..') && ($skindef != '.svn')) {
                $skindef = str_replace('.css', '', $skindef);
                echo '<option' . ($set_user['skin'] == $skindef ? ' selected="selected">' : '>') . $skindef . '</option>';
            }
        }
        closedir($dir);
        echo '</select>';
        echo '</p><p><input type="submit" name="submit" value="保存"/></p></div></form>';
        echo '<div class="phdr"><a href="my_set.php?reset&amp;token=' . csrf_token() . '">重置设置</a></div>';
        echo '<p><a href="../index.php?act=cab">个人中心</a></p>';
}

require_once ('../incfiles/end.php');

?>