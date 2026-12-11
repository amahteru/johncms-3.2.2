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

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 表情</div>';
if ($total = smileys(0, 2)) {
    echo '<div class="gmenu"><p>表情缓存更新成功</p></div>';
}
else {
    echo '<div class="rmenu"><p>表情缓存访问失败</p></div>';
    $total = 0;
}
echo '<div class="phdr">表情总数：' . $total . '</div>';
echo '<p><a href="index.php">管理面板</a></p>';

?>