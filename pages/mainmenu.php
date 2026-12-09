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

require_once ('incfiles/class_mainpage.php');
$mp = new mainpage();
echo $mp->news;
echo '<div class="phdr"><b>信息</b></div>';
echo '<div class="menu"><a href="str/news.php">新闻存档</a> (' . $mp->newscount . ')</div>';
echo '<div class="menu"><a href="index.php?act=info">更多信息</a></div>';
echo '<div class="menu"><a href="index.php?act=users">活跃会员</a></div>';
echo '<div class="phdr"><b>交流</b></div>';
echo '<div class="menu"><a href="str/guest.php">留言板</a> (' . gbook() . ')</div>';
echo '<div class="menu"><a href="forum/">论坛</a> (' . wfrm() . ')</div>';
echo '<div class="menu"><a href="chat/">聊天室</a> (' . wch(0, 1) . ')</div>';
echo '<div class="phdr"><b>实用</b></div>';
echo '<div class="menu"><a href="download/">下载区</a> (' . dload() . ')</div>';
echo '<div class="menu"><a href="library/">文库</a> (' . stlib() . ')</div>';
echo '<div class="menu"><a href="gallery/">相册</a> (' . fgal() . ')</div>';

?>