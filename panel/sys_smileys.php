<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights < 7)
    die('Error: restricted access');

echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 表情</div>';
if ($total = smileys(0, 2)) {
    echo '<div class="gmenu"><p>表情缓存已更新</p></div>';
}
else {
    echo '<div class="rmenu"><p>访问表情缓存时出错</p></div>';
    $total = 0;
}
echo '<div class="phdr">表情总数： ' . $total . '</div>';
echo '<p><a href="index.php">管理面板</a></p>';

?>