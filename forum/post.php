<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                                                                    //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@johncms.com                     //
// Олег Касьянов aka AlkatraZ          alkatraz@johncms.com                   //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
if (empty ($_GET['id'])) {
    echo "错误！<br/><a href='?'>返回论坛</a><br/>";
    require_once ("../incfiles/end.php");
    exit;
}
$req = db_query("SELECT `forum`.*, `users`.`sex`, `users`.`rights`, `users`.`lastdate`, `users`.`status`, `users`.`datereg`
FROM `forum` LEFT JOIN `users` ON `forum`.`user_id` = `users`.`id`
WHERE `forum`.`type` = 'm' AND `forum`.`id` = ?" . ($rights
>= 7 ? "" : " AND `forum`.`close` != '1'") . " LIMIT 1", array ($id));
$res = $req->fetch();
$them = $res ? db_query("SELECT * FROM `forum` WHERE `type` = 't' AND `id` = ?", array ($res['refid']))->fetch() : false;
if (!$them || ($them['close'] == 1 && $rights < 7)) {
    echo '<div class="rmenu"><p>帖子不存在或已删除！<br /><a href="index.php">返回论坛</a></p></div>';
    require_once ("../incfiles/end.php");
    exit;
}
echo '<div class="phdr"><b>主题：</b>' . $them['text'] . '</div><div class="menu">';
if ($res['sex'])
    echo '<img src="../theme/' . $set_user['skin'] . '/images/' . ($res['sex'] == 'm' ? 'm' : 'w') . '.png" alt=""  width="16" height="16"/>&nbsp;';
else
    echo '<img src="../images/del.png" width="12" height="12" />&nbsp;';
if ($user_id && $user_id != $res['user_id']) {
    echo '<a href="../str/anketa.php?id=' . $res['user_id'] . '&amp;fid=' . $res['id'] . '"><b>' . $res['from'] . '</b></a> ';
    echo '<a href="index.php?act=say&amp;id=' . $res['id'] . '&amp;start=' . $start . '"> [回]</a> <a href="index.php?act=say&amp;id=' . $res['id'] . '&amp;start=' . $start . '&amp;cyt"> [引]</a>';
}
else {
    echo '<b>' . $res['from'] . '</b>';
}
switch ($res['rights']) {
    case 7 :
        echo " [管理] ";
        break;
    case 6 :
        echo " [超版] ";
        break;
    case 3 :
        echo " [论坛版主] ";
        break;
    case 1 :
        echo " [执法] ";
        break;
}
echo ($realtime > $res['lastdate'] + 300 ? '<span class="red"> [离线]</span>' : '<span class="green"> [在线]</span>');
echo ' <span class="gray">(' . date("Y-m-d H:i", $res['time'] + $set_user['sdvig'] * 3600) . ')</span><br/>';
if (!empty ($res['status']))
    echo '<div class="status"><img src="../images/star.gif" alt=""/>&nbsp;' . $res['status'] . '</div>';
$text = htmlentities($res['text'], ENT_QUOTES, 'UTF-8');
$text = nl2br($text);
$text = tags($text);
if ($set_user['smileys'])
    $text = smileys($text, ($res['rights'] >= 1) ? 1 : 0);
echo $text . '</div>';
$page = ceil(db_query("SELECT COUNT(*) FROM `forum` WHERE `refid` = ? AND `id` " . ($set_forum['upfp'] ? ">=" : "<=") . " ?", array ($res['refid'], $id))->fetchColumn() / $kmess);
echo '<div class="phdr"><a href="index.php?id=' . $res['refid'] . '&amp;page=' . $page . '">返回主题</a></div>';
echo '<p><a href="index.php">返回论坛</a></p>';

?>