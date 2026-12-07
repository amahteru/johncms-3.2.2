<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if (!empty ($cms_ads[2]))
    echo '<div class="gmenu">' . $cms_ads[2] . '</div>';

echo '</div><div class="fmenu">';
if ($headmod != "mainpage" || ($headmod == 'mainpage' && $act))
    echo '<a href=\'' . $home . '\'>На главную</a><br/>';

if (!empty($set_user['quick_go'])) {
    echo '<form action="' . $home . '/go.php" method="post">';
    echo '<div><select name="adres" style="font-size:x-small">
	<option selected="selected">Быстрый переход</option>
	<option value="guest">Гостевая</option>
	<option value="forum">Форум</option>
    <option value="news">Новости</option>
    <option value="gallery">Галерея</option>
    <option value="down">Загрузки</option>
    <option value="lib">Библиотека</option>
    <option value="chat">Чат</option>
    <option value="gazen">Газенвагенъ</option>
    </select><input type="submit" value="Go!" style="font-size:x-small"/>';
    echo '</div></form>';
}
echo '</div><div class="footer">' . usersonline() . '</div>';

echo '<div style="text-align:center">';
echo '<p><b>' . $copyright . '</b></p>';
if (!$user_id || ($user_id && !empty($set_user['gzip'])))
    zipcount();
if (!$user_id || ($user_id && !empty($set_user['online'])))
    timeonline();
if (!$user_id || ($user_id && !empty($set_user['movings'])))
    echo 'Переходов: ' . ($movings ?? '');
counters();

if (!empty ($cms_ads[3]))
    echo $cms_ads[3];

echo '<div><small>JohnCMS</small></div>';
echo '</div></body></html>';

?>