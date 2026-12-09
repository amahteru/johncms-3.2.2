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

defined('_IN_JOHNCMS') or die('Error: restricted access');

if (!empty ($cms_ads[2]))
    echo '<div class="gmenu">' . $cms_ads[2] . '</div>';

echo '</div><div class="fmenu">';
$headmod = $headmod ?? '';
if ($headmod != "mainpage" || ($headmod == 'mainpage' && $act))
    echo '<a href=\'' . $home . '\'>返回首页</a><br/>';

if (!empty($set_user['quick_go'])) {
    echo '<form action="' . $home . '/go.php" method="post">';
    echo '<div><select name="adres" style="font-size:x-small">
	<option selected="selected">快速跳转</option>
	<option value="guest">留言板</option>
	<option value="forum">论坛</option>
    <option value="news">新闻</option>
    <option value="gallery">相册</option>
    <option value="down">下载区</option>
    <option value="lib">文库</option>
    <option value="chat">聊天室</option>
    </select><input type="submit" value="跳转" style="font-size:x-small"/>';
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
    echo '页面跳转：' . ($movings ?? '');
counters();

if (!empty ($cms_ads[3]))
    echo $cms_ads[3];

echo '<div><small>JohnCMS</small></div>';
echo '</div></body></html>';

?>