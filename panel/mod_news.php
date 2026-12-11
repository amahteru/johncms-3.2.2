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

if ($rights < 7) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 首页新闻</div>';
if (!empty ($set['news'])) {
    if (isset ($_POST['submit'])) {
        $view = isset ($_POST['view']) ? intval($_POST['view']) : 0;
        $size = isset ($_POST['size']) ? intval($_POST['size']) : 200;
        $quantity = isset ($_POST['quantity']) ? intval($_POST['quantity']) : 5;
        $days = isset ($_POST['days']) ? intval($_POST['days']) : 3;
        $breaks = isset ($_POST['breaks']) ? intval($_POST['breaks']) : 0;
        $smileys = isset ($_POST['smileys']) ? intval($_POST['smileys']) : 0;
        $tags = isset ($_POST['tags']) ? intval($_POST['tags']) : 0;
        $kom = isset ($_POST['kom']) ? intval($_POST['kom']) : 0;
        if ($view < 0 || $view > 3 || $size < 50 || $size > 500 || $quantity < 1 || $quantity > 15 || $days < 0 || $days > 15 || $breaks < 0 || $breaks > 1) {
            echo '<p>错误！<br />输入的数值超出允许范围<br /><a href="index.php?act=mod_news">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        $settings = array('view' => $view, 'size' => $size, 'quantity' => $quantity, 'days' => $days, 'breaks' => $breaks, 'smileys' => $smileys, 'tags' => $tags, 'kom' => $kom);
        db_query("UPDATE `cms_settings` SET `val` = ? WHERE `key` = 'news'", array (serialize($settings)));
        header("location: index.php?act=mod_news&set");
    }
    else {
        if (isset ($_GET['set'])) {
            echo '<div class="rmenu">设置已保存</div>';
        }
        $settings = unserialize($set['news']);
        echo '<form action="index.php?act=mod_news" method="post">';
        echo '<div class="menu"><p><h3>显示样式</h3>';
        echo '&nbsp;<input type="radio" value="1" name="view" ' . ($settings['view'] == 1 ? 'checked="checked"' : '') . '/>&nbsp;标题 + 正文<br />';
        echo '&nbsp;<input type="radio" value="2" name="view" ' . ($settings['view'] == 2 ? 'checked="checked"' : '') . '/>&nbsp;仅标题<br />';
        echo '&nbsp;<input type="radio" value="3" name="view" ' . ($settings['view'] == 3 ? 'checked="checked"' : '') . '/>&nbsp;仅正文<br />';
        echo '&nbsp;<input type="radio" value="0" name="view" ' . ($settings['view'] == 0 ? 'checked="checked"' : '') . '/>&nbsp;<b>不显示</b></p>';
        echo '<p>&nbsp;<input name="breaks" type="checkbox" value="1" ' . ($settings['breaks'] ? 'checked="checked"' : '') . ' />&nbsp;换行<br />';
        echo '&nbsp;<input name="smileys" type="checkbox" value="1" ' . ($settings['smileys'] ? 'checked="checked"' : '') . ' />&nbsp;表情<br />';
        echo '&nbsp;<input name="tags" type="checkbox" value="1" ' . ($settings['tags'] ? 'checked="checked"' : '') . ' />&nbsp;标签 (BBcode)<br />';
        echo '&nbsp;<input name="kom" type="checkbox" value="1" ' . ($settings['kom'] ? 'checked="checked"' : '') . ' />&nbsp;评论</p>';
        echo '<p><h3>正文长度</h3>&nbsp;<input type="text" size="3" maxlength="3" name="size" value="' . $settings['size'] . '" />&nbsp;(50 - 500)</p>';
        echo '<p><h3>新闻数量</h3>&nbsp;<input type="text" size="3" maxlength="2" name="quantity" value="' . $settings['quantity'] . '" />&nbsp;(1 - 15)</p>';
        echo '<p><h3>显示天数</h3><input type="text" size="3" maxlength="2" name="days" value="' . $settings['days'] . '" />&nbsp;(0 - 15)<br /><small>0 表示不限制</small></p>';
        echo '<p><input type="submit" value="保存" name="submit" /></p></div>';
        echo '<div class="phdr"><a href="../str/news.php">前往新闻</a></div>';
        echo '</form>';
    }
}
else {
    $settings = serialize(array('view' => '1', 'size' => '200', 'quantity' => '5', 'days' => '3', 'breaks' => '1', 'smileys' => '0', 'tags' => '0', 'kom' => '1'));
    db_query("INSERT INTO `cms_settings` SET `key` = 'news', `val` = ?", array ($settings));
    echo '<div class="menu"><p>模块尚未配置，将使用默认设置。<br /></p></div><div class="bmenu"><a href="index.php?act=mod_news">继续</a></div>';
}

echo '<p><a href="index.php">管理面板</a></p>';

?>