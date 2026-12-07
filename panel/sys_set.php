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

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights != 9)
    die('Error: restricted access');

echo '<div class="phdr"><a href="index.php"><b>Админ панель</b></a> | Настройка системы</div>';
if (isset ($_POST['submit'])) {
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'skindef'", array (check($_POST['skindef'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'emailadmina'", array (htmlspecialchars($_POST['madm'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'sdvigclock'", array (intval($_POST['sdvigclock'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'copyright'", array (check($_POST['copyright'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'homeurl'", array (check($_POST['homeurl'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'flsz'", array (intval($_POST['flsz'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'gzip'", array (intval($_POST['gz'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'fmod'", array (intval($_POST['fm'] ?? null)));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'meta_key'", array (check($_POST['meta_key'])));
    db_query("UPDATE `cms_settings` SET `val`=? WHERE `key` = 'meta_desc'", array (check($_POST['meta_desc'])));
    $req = db_query("SELECT * FROM `cms_settings`");
    $set = array();
    while ($res = $req->fetch(PDO::FETCH_NUM)) $set[$res[0]] = $res[1];
    echo '<div class="rmenu">Сайт настроен</div>';
}
echo '<form action="index.php?act=sys_set" method="post"><div class="menu"><p>';
echo '<h3>Настройка часов</h3>';
echo '&nbsp;<input type="text" name="sdvigclock" size="2" maxlength="2" value="' . $set['sdvigclock'] . '"/> Сдвиг времени (+-12)<br />';
echo '&nbsp;<span style="font-weight:bold; background-color:#CCC">' . date("H:i") . '</span> Системное время';
echo '</p><p><h3>Функции системы</h3>';
echo '&nbsp;Адрес сайта без слэша в конце:<br/>&nbsp;<input type="text" name="homeurl" value="' . htmlentities($set['homeurl']) . '"/><br/>';
echo '&nbsp;Копирайт сайта:<br/>&nbsp;<input type="text" name="copyright" value="' . htmlentities($set['copyright'], ENT_QUOTES, 'UTF-8') . '"/><br/>';
echo '&nbsp;E-mail сайта:<br/>&nbsp;<input name="madm" maxlength="50" value="' . htmlentities($set['emailadmina']) . '"/><br />';
echo '&nbsp;Макс. размер файлов(кб.):<br />&nbsp;<input type="text" name="flsz" value="' . intval($set['flsz']) . '"/><br />';
echo '&nbsp;<input name="gz" type="checkbox" value="1" ' . ($set['gzip'] ? 'checked="checked"' : '') . ' />&nbsp;GZIP сжатие';
echo '</p><p><h3>META тэги</h3>';
echo '&nbsp;Ключевые слова:<br />&nbsp;<textarea cols="20" rows="4" name="meta_key">' . $set['meta_key'] . '</textarea><br />';
echo '&nbsp;Описание:<br />&nbsp;<textarea cols="20" rows="4" name="meta_desc">' . $set['meta_desc'] . '</textarea>';
echo '</p><p><h3>Тема оформления</h3>&nbsp;<select name="skindef">';
$dir = opendir('../theme');
while ($skindef = readdir($dir)) {
    if (($skindef != '.') && ($skindef != '..') && ($skindef != '.svn')) {
        $skindef = str_replace('.css', '', $skindef);
        echo '<option' . ($set['skindef'] == $skindef ? ' selected="selected">' : '>') . $skindef . '</option>';
    }
}
closedir($dir);
echo '</select>';
echo '</p><p><input type="submit" name="submit" value="Сохранить"/></p></div></form>';
echo '<div class="phdr">&nbsp;</div>';
echo '<p><a href="index.php">Админ панель</a></p>';

?>