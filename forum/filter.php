<?php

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
            echo '<div class="rmenu"><p>您没有选择任何作者<br /><a href="index.php?act=filter&amp;id=' . $id . '&amp;start=' . $start . '">返回</a></p></div>';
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
        $req = db_query("SELECT *, COUNT(`from`) AS `count` FROM `forum` WHERE `refid` = ? GROUP BY `from` ORDER BY `from`", array ($id));
        $total = $req->rowCount();
        if ($total > 0) {
            echo '<form action="index.php?act=filter&amp;id=' . $id . '&amp;start=' . $start . '&amp;do=set" method="post">';
            echo '<div class="phdr">帖子筛选</div>';
            $i = 0;
            while ($res = $req->fetch()) {
                echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                echo '<input type="checkbox" name="users[]" value="' . $res['user_id'] . '"/>&nbsp;';
                echo '<a href="../str/anketa.php?id=' . $res['user_id'] . '">' . $res['from'] . '</a> [' . $res['count'] . ']</div>';
                ++$i;
            }
            echo
            '<div class="phdr"><small>勾选需要的作者后点击按钮 &quot;筛选&quot;<br />筛选后只显示所选作者的帖子。</small></div>';
            echo '<input type="submit" value="筛选" name="submit" /></form>';
        }
        else {
            echo '错误';
        }
}

echo '<p><a href="index.php?id=' . $id . '&amp;start=' . $start . '">返回主题</a></p>';
require_once ('../incfiles/end.php');

?>