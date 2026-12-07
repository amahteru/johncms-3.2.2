<?php

define('_IN_JOHNCMS', 1);

$headmod = 'info';
$textl = '信息';
$rootpath = '';
require_once ('incfiles/core.php');
require_once ('incfiles/head.php');

$do = isset ($_GET['do']) ? $_GET['do'] : '';
switch ($do) {
        case 'actmail' :
            include_once ('pages/actmail.txt');
            break;

        case 'forum' :
        include_once ('pages/forum.txt');
        break;

    case 'forumfaq' :
        include_once ('pages/forumfaq.txt');
        break;

    case 'trans' :
        include_once ('pages/trans.txt');
        break;

    default :
        echo '<div class="menu"><a href="read.php?do=actmail">激活 e-mail</a></div>';
        echo '<div class="menu"><a href="read.php?do=forum">论坛规则</a></div>';
        echo '<div class="menu"><a href="read.php?do=forumfaq">FAQ 标签说明</a></div>';
        echo '<div class="menu"><a href="read.php?do=trans">转写说明</a></div>';
        echo '<div class="menu"><a href="str/smile.php?">表情</a></div>';
}

if ($do)
        echo '<a href="read.php">返回 FAQ</a><br /><br />';

require_once ('incfiles/end.php');

?>