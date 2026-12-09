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

$headmod = 'info';
$textl = '帮助信息';
$rootpath = '';
require_once ('incfiles/core.php');
require_once ('incfiles/head.php');

$do = isset ($_GET['do']) ? $_GET['do'] : '';
switch ($do) {
    case 'forum' :
        include_once ('pages/forum.txt');
        break;

    case 'forumfaq' :
        include_once ('pages/forumfaq.txt');
        break;

    default :
        echo '<div class="menu"><a href="read.php?do=forum">论坛规则</a></div>';
        echo '<div class="menu"><a href="read.php?do=forumfaq">标签使用说明</a></div>';
        echo '<div class="menu"><a href="str/smile.php?">表情列表</a></div>';
}

if ($do)
        echo '<a href="read.php">返回常见问题</a><br /><br />';

require_once ('incfiles/end.php');

?>