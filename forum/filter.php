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

require_once ('../incfiles/head.php');
if (!$id) {
    echo '<div class="rmenu">错误！<br /><a href="index.php">返回论坛</a></div>';
    require_once ('../incfiles/end.php');
    exit;
}

$do
    = isset ($_GET['do']) ? trim($_GET['do']) : '';
switch ($do
        ) {
        case 'unset' :
            unset ($_SESSION['fsort_id']);
            unset ($_SESSION['fsort_users']);
            header("Location: index.php?id=$id");
            break;

        case 'set' :
        $users = isset ($_POST['users']) ? $_POST['users'] : '';
        if (empty ($_POST['users'])) {
            echo '<div class="rmenu"><p>您尚未选择任何作者<br /><a href="index.php?act=filter&amp;id=' . $id . '&amp;start=' . $start . '">返回</a></p></div>';
            require_once ('../incfiles/end.php');
            exit;
        }
        $array = array();
        foreach ($users as $val) {
            $array [] = intval($val);
        }
        $_SESSION['fsort_id'] = $id;
        $_SESSION['fsort_users'] = serialize($array);
        header("Location: index.php?id=$id");
        break;

    default :
        $topic = db_query("SELECT `id` FROM `forum` WHERE `id` = ? AND `type` = 't'" . ($rights >= 7 ? "" : " AND `close` != '1'") . " LIMIT 1", array ($id))->fetch();
        $req = $topic ? db_query("SELECT *, COUNT(`from`) AS `count` FROM `forum` WHERE `refid` = ? AND `type` = 'm'" . ($rights >= 7 ? "" : " AND `close` != '1'") . " GROUP BY `from` ORDER BY `from`", array ($id)) : false;
        $total = $req ? $req->rowCount() : 0;
        if ($total > 0) {
            echo '<form action="index.php?act=filter&amp;id=' . $id . '&amp;start=' . $start . '&amp;do=set" method="post">';
            echo '<div class="phdr">筛选帖子</div>';
            $i = 0;
            while ($res = $req->fetch()) {
                echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                echo '<input type="checkbox" name="users[]" value="' . $res['user_id'] . '"/>&nbsp;';
                echo '<a href="../str/anketa.php?id=' . $res['user_id'] . '">' . $res['from'] . '</a> [' . $res['count'] . ']</div>';
                ++$i;
            }
            echo
            '<div class="phdr"><small>勾选需要的作者并点击“筛选”按钮<br />筛选后将仅显示所选作者发布的帖子。</small></div>';
            echo '<input type="submit" value="筛选" name="submit" /></form>';
        }
        else {
            echo '错误';
        }
}

echo '<p><a href="index.php?id=' . $id . '&amp;start=' . $start . '">返回主题</a></p>';
require_once ('../incfiles/end.php');

?>