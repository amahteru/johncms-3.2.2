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

if ($rights != 9) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 系统设置</div>';
if (isset ($_POST['submit'])) {
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'skindef'", array (check($_POST['skindef'] ?? '')));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'emailadmina'", array (htmlspecialchars($_POST['madm'] ?? '', ENT_QUOTES, 'UTF-8')));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'sdvigclock'", array (intval($_POST['sdvigclock'] ?? 0)));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'copyright'", array (check($_POST['copyright'] ?? '')));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'homeurl'", array (check($_POST['homeurl'] ?? '')));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'flsz'", array (intval($_POST['flsz'] ?? 0)));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'gzip'", array (intval($_POST['gz'] ?? 0)));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'fmod'", array (intval($_POST['fm'] ?? 0)));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'meta_key'", array (check(preg_replace('/\s+/', ' ', $_POST['meta_key'] ?? ''))));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'meta_desc'", array (check(preg_replace('/\s+/', ' ', $_POST['meta_desc'] ?? ''))));
    $req = db_query("SELECT * FROM `cms_settings`");
    $set = array();
    while ($res = $req->fetch(PDO::FETCH_NUM)) $set[$res[0]] = $res[1];
    echo '<div class="rmenu">设置已保存</div>';
}
echo '<form action="index.php?act=sys_set" method="post"><div class="menu"><p>';
echo '<h3>时间设置</h3>';
echo '&nbsp;<input type="text" name="sdvigclock" size="2" maxlength="2" value="' . $set['sdvigclock'] . '"/> 时差偏移 (+-12)<br />';
echo '&nbsp;<span style="font-weight:bold; background-color:#CCC">' . date("H:i") . '</span> 系统时间';
echo '</p><p><h3>系统功能</h3>';
echo '&nbsp;站点地址（末尾不带斜杠）：<br/>&nbsp;<input type="text" name="homeurl" value="' . htmlspecialchars($set['homeurl'], ENT_QUOTES, 'UTF-8', false) . '"/><br/>';
echo '&nbsp;站点版权：<br/>&nbsp;<input type="text" name="copyright" value="' . htmlspecialchars($set['copyright'], ENT_QUOTES, 'UTF-8', false) . '"/><br/>';
echo '&nbsp;站点邮箱：<br/>&nbsp;<input name="madm" maxlength="50" value="' . htmlspecialchars($set['emailadmina'], ENT_QUOTES, 'UTF-8', false) . '"/><br />';
echo '&nbsp;最大文件大小（KB）：<br />&nbsp;<input type="text" name="flsz" value="' . intval($set['flsz']) . '"/><br />';
echo '&nbsp;<input name="gz" type="checkbox" value="1" ' . ($set['gzip'] ? 'checked="checked"' : '') . ' />&nbsp;GZIP 压缩';
echo '</p><p><h3>META 标签</h3>';
echo '&nbsp;关键词：<br />&nbsp;<textarea cols="20" rows="4" name="meta_key">' . $set['meta_key'] . '</textarea><br />';
echo '&nbsp;站点描述：<br />&nbsp;<textarea cols="20" rows="4" name="meta_desc">' . $set['meta_desc'] . '</textarea>';
echo '</p><p><h3>界面主题</h3>&nbsp;<select name="skindef">';
$dir = opendir('../theme');
while ($skindef = readdir($dir)) {
    if (($skindef != '.') && ($skindef != '..') && ($skindef != '.svn')) {
        $skindef = str_replace('.css', '', $skindef);
        echo '<option' . ($set['skindef'] == $skindef ? ' selected="selected">' : '>') . $skindef . '</option>';
    }
}
closedir($dir);
echo '</select>';
echo '</p><p><input type="submit" name="submit" value="保存"/></p></div></form>';
echo '<div class="phdr">&nbsp;</div>';
echo '<p><a href="index.php">管理面板</a></p>';

?>