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

$headmod = 'mainpage';

$rootpath = '';

require_once ('incfiles/core.php');
require_once ('incfiles/head.php');

if (isset ($_GET['err']))
    $act = 404;
switch ($act) {
    case '404' :
        echo display_error('您请求的页面不存在');
        break;

    case 'users' :
        echo '<div class="phdr"><b>社区成员</b></div>';
        echo '<div class="menu"><a href="str/users_search.php">查找用户</a></div>';
        echo '<div class="menu"><a href="str/users.php">用户列表</a> (' . kuser() . ')</div>';
        $mon = date("m", $realtime);
        if (substr($mon, 0, 1) == 0) {
            $mon = str_replace("0", "", $mon);
        }
        $day = date("d", $realtime);
        if (substr($day, 0, 1) == 0) {
            $day = str_replace("0", "", $day);
        }
        $brth = db_query("SELECT COUNT(*) FROM `users` WHERE `dayb` = ? AND `monthb` = ? AND `preg` = '1'", array ($day, $mon))->fetchColumn();
        if ($brth)
            echo '<div class="menu"><a href="str/brd.php">今日寿星</a> (' . $brth . ')</div>';
        echo '<div class="menu"><a href="str/moders.php">管理团队</a></div>';
        echo '<div class="menu"><a href="str/users_top.php">活跃排行</a></div>';
        echo '<div class="phdr">&nbsp;</div>';
        break;

    case 'info' :
        echo '<div class="phdr"><b>更多信息</b></div>';
        echo '<div class="menu"><a href="str/smile.php">表情</a></div>';
        echo '<div class="menu"><a href="str/avatar.php">头像</a></div>';
        echo '<div class="menu"><a href="read.php?">常见问题（FAQ）</a></div>';
        $_SESSION['refsm'] = '../index.php?act=info';
        break;

    case 'cab' :
        if (!$user_id) {
            echo display_error('仅限注册用户');
            require_once ('incfiles/end.php');
            exit;
        }
        echo '<div class="phdr"><b>个人中心</b></div>';
        echo '<div class="gmenu"><p><h3><img src="images/rate.gif" width="16" height="16" class="left" />&nbsp;我的动态</h3><ul>';
        echo '<li><a href="str/my_stat.php?act=forum">最近发帖</a></li>';
        echo '<li><a href="str/my_stat.php">我的统计</a></li>';
        if ($rights >= 1) {
            $guest = gbook(2);
            echo '<li><a href="str/guest.php?act=ga&amp;do=set">管理员俱乐部</a> (<span class="red">' . $guest . '</span>)</li>';
            echo '<li><span class="red"><a href="' . $admp . '/index.php"><b>管理面板</b></a></span></li>';
        }
        echo '</ul></p></div>';
        echo '<div class="menu"><p><h3><img src="images/mail.png" width="16" height="16" class="left" />&nbsp;我的私信</h3><ul>';
        $count_mail = db_query("SELECT COUNT(*) FROM `privat` WHERE `user` = ? AND `type` = 'in'", array ($login))->fetchColumn();
        $count_newmail = db_query("SELECT COUNT(*) FROM `privat` WHERE `user` = ? AND `type` = 'in' AND `chit` = 'no'", array ($login))->fetchColumn();
        echo '<li><a href="str/pradd.php?act=in">收件箱</a>&nbsp;(' . $count_mail . ($count_newmail ? '&nbsp;/&nbsp;<span class="red"><a href="str/pradd.php?act=in&amp;new">+' . $count_newmail . '</a></span>' : '') . ')</li>';
        $count_sentmail = db_query("SELECT COUNT(*) FROM `privat` WHERE `author` = ? AND `type` = 'out'", array ($login))->fetchColumn();
        $count_sentunread = db_query("SELECT COUNT(*) FROM `privat` WHERE `author` = ? AND `type` = 'out' AND `chit` = 'no'", array ($login))->fetchColumn();
        echo '<li><a href="str/pradd.php?act=out">发件箱</a>&nbsp;(' . $count_sentmail . ($count_sentunread ? '&nbsp;/&nbsp;<span class="red">' . $count_sentunread . '</span>' : '') . ')</li>';
        $count_files = db_query("SELECT COUNT(*) FROM `privat` WHERE `user` = ? AND `type` = 'in' AND `attach` != ''", array ($login))->fetchColumn();
        if (empty($ban['1']) && empty($ban['3']))
            echo '<p><form action="str/pradd.php?act=write" method="post"><input type="submit" value=" 写私信 " /></form></p>';
        echo '</ul><h3><img src="images/contacts.png" width="16" height="16" class="left" />&nbsp;我的联系人</h3><ul>';
        $count_contacts = db_query("SELECT COUNT(*) FROM `privat` WHERE `me` = ? AND `cont` != ''", array ($login))->fetchColumn();
        echo '<li><a href="str/cont.php">联系人</a>&nbsp;(' . $count_contacts . ')</li>';
        $count_ignor = db_query("SELECT COUNT(*) FROM `privat` WHERE `me` = ? AND `ignor` != ''", array ($login))->fetchColumn();
        echo '<li><a href="str/ignor.php">黑名单</a>&nbsp;(' . $count_ignor . ')</li>';
        echo '</ul></p></div>';
        echo '<div class="bmenu"><p><h3><img src="images/settings.png" width="16" height="16" class="left" />&nbsp;我的设置</h3><ul>';
        echo '<li><a href="str/anketa.php">个人资料</a></li>';
        echo '<li><a href="str/my_pass.php">修改密码</a></li>';
        echo '<li><a href="str/my_set.php">常规设置</a></li>';
        echo '<li><a href="str/my_set.php?act=forum">论坛设置</a></li>';
        echo '<li><a href="str/my_set.php?act=chat">聊天室设置</a></li>';
        echo '</ul></p></div>';
        break;

    case 'digest' :
        if (!$user_id) {
            echo display_error('仅限注册用户');
            require_once ('incfiles/end.php');
            exit;
        }
        echo '<div class="phdr">动态摘要</div>';
        echo '<div class="gmenu"><p>你好，<b>' . $login . '</b><br/>欢迎来到 ' . $copyright . '！<br /><a href="index.php">进入网站</a></p></div>';
        if ($datauser['dayb'] == $day && $datauser['monthb'] == $mon) {
            echo '<div class="rmenu"><p>祝您生日快乐！！！</p></div>';
        }
        if ($rights >= 1) {
            $newusers_total = db_query("SELECT COUNT(*) FROM `users` WHERE `datereg` > ? AND `preg` = '1'", array ($realtime - 86400))->fetchColumn();
            $reg_total = db_query("SELECT COUNT(*) FROM `users` WHERE `preg` = 0")->fetchColumn();
            $ban_total = db_query("SELECT COUNT(*) FROM `cms_ban_users` WHERE `ban_time`>?", array ($realtime))->fetchColumn();
            echo '<div class="bmenu">后台待办</div>';
            echo '<div class="menu"><ul>';
            if ($newusers_total > 0)
                echo '<li><a href="str/users.php">新注册用户</a> (' . $newusers_total . ')</li>';
            if ($reg_total > 0)
                echo '<li><a href="' . $admp . '/index.php?act=usr_reg">待审核注册</a> (' . $reg_total . ')</li>';
            if ($ban_total > 0)
                echo '<li><a href="' . $admp . '/index.php?act=usr_ban">被封禁用户</a> (' . $ban_total . ')</li>';
            $total_libmod = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'bk' AND `moder` = 0")->fetchColumn();
            if ($total_libmod > 0)
                echo '<li><a href="library/index.php?act=moder">文库待审</a> (' . $total_libmod . ')</li>';
            $total_admin = gbook(2);
            if ($total_admin > 0)
                echo '<li><a href="str/guest.php?act=ga&amp;do=set">管理员俱乐部</a> (' . $total_admin . ')</li>';
            if (!$newusers_total && !$reg_total && !$ban_total && !$total_libmod && !$total_admin)
                echo '暂无新事项';
            echo '</ul></div>';
        }
        echo '<div class="bmenu">站点最新动态</div><div class="menu"><ul>';
        $total_news = db_query("SELECT COUNT(*) FROM `news` WHERE `time` > " . ($realtime - 86400))->fetchColumn();
        if ($total_news > 0)
            echo '<li><a href="str/news.php">新闻</a> (' . $total_news . ')</li>';
        $total_forum = forum_new();
        if ($total_forum > 0)
            echo '<li><a href="forum/index.php?act=new">论坛</a> (' . $total_forum . ')</li>';
        $total_guest = gbook(1);
        if ($total_guest > 0)
            echo '<li><a href="str/guest.php?act=ga">留言板</a> (' . $total_guest . ')</li>';
        $total_gal = fgal(1);
        if ($total_gal > 0)
            echo '<li><a href="gallery/index.php?act=new">相册</a> (' . $total_gal . ')</li>';
        $total_karma = 0;
        if($set_karma['on']) {
           $total_karma = db_query("SELECT COUNT(*) FROM `karma_users` WHERE `karma_user` = ? AND `time` > " . ($realtime - 86400), array ($user_id))->fetchColumn();
           if ($total_karma > 0)
               echo '<li><a href="str/karma.php?act=new">新声望评价</a> (' . $total_karma . ')</li>';
        }
        $old = $realtime - (3 * 24 * 3600);
        $total_lib = db_query("SELECT COUNT(*) FROM `lib` WHERE `type` = 'bk' AND `moder` = 1 AND `time` > " . $old)->fetchColumn();
        if ($total_lib > 0)
            echo '<li><a href="library/index.php?act=new">文库</a> (' . $total_lib . ')</li>';
        if (!$total_news && !$total_forum && !$total_guest && !$total_gal && !$total_lib && !$total_karma)
            echo '暂无新动态';
        $last = isset ($_GET['last']) ? intval($_GET['last']) : $datauser['lastdate'];
        echo '</ul></div><div class="phdr">上次访问：' . date("Y-m-d H:i", $last) . '</div>';
        break;

    default :
        include_once 'pages/mainmenu.php';
}

require_once ('incfiles/end.php');

?>