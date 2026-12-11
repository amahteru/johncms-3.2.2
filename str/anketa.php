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
$headmod = 'anketa';
require_once('../incfiles/core.php');
if (!$user_id) {
    require_once('../incfiles/head.php');
    echo display_error('仅限注册用户访问');
    require_once('../incfiles/end.php');
    exit;
}
if ($id && $id != $user_id) {
    $req = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
    if ($req->rowCount()) {
        $user = $req->fetch();
        $textl = '个人资料：' . $user['name'];
    } else {
        require_once('../incfiles/head.php');
        echo display_error('该用户不存在');
        require_once("../incfiles/end.php");
        exit;
    }
} else {
    $id = false;
    $textl = '我的个人资料';
    $user = $datauser;
}

require_once('../incfiles/head.php');

echo '<div class="phdr"><b>' . ($id ? '用户资料' : '我的资料') . '</b></div>';
if ($user['dayb'] == $day && $user['monthb'] == $mon) {
    echo '<div class="gmenu">今天是 TA 的生日！！！</div>';
}
echo '<div class="gmenu"><p><h3><img src="../theme/' . $set_user['skin'] . '/images/' . ($user['sex'] == 'm' ? 'm' : 'w') . ($user['datereg'] > $realtime - 86400 ? '_new' : '') . '.png" width="16" height="16" class="left" />&nbsp;';
echo '<b>' . $user['name'] . '</b> (id: ' . $user['id'] . ')';
if ($realtime > $user['lastdate'] + 300) {
    echo '<span class="red"> [离线]</span>';
    $lastvisit = date("Y-m-d H:i", $user['lastdate']);
} else {
    echo '<span class="green"> [在线]</span>';
}
echo '</h3><ul>';
if (file_exists(('../files/avatar/' . $user['id'] . '.png'))) {
    echo '<li>头像：<br /><img src="../files/avatar/' . $user['id'] . '.png" width="32" height="32" alt="' . $user['name'] . '" /></li>';
}
if (file_exists(('../files/photo/' . $user['id'] . '_small.jpg')))
    echo '<li>照片：<br /><a href="../files/photo/' . $user['id'] . '.jpg"><img src="../files/photo/' . $user['id'] . '_small.jpg" alt="' . $user['name'] . '" border="0" /></a></li>';
if (!empty($user['status']))
    echo '<li><span class="gray">状态：</span>' . $user['status'] . '</li>';
echo '<li><span class="gray">用户名：</span> <b>' . $user['name_lat'] . '</b></li>';
if ($user['rights']) {
    echo '<li><span class="gray">职位：</span> ';
    $rank = array (
        1 => '执法员',
        2 => '聊天室版主',
        3 => '论坛版主',
        4 => '下载区版主',
        5 => '文库版主',
        6 => '超级版主',
        7 => '管理员',
        9 => '超级管理员'
    );
    echo '<span class="red"><b>' . $rank[$user['rights']] . '</b></span>';
    echo '</li>';
}
if (isset($lastvisit))
    echo '<li><span class="gray">最后访问：</span> ' . $lastvisit . '</li>';
if ($rights >= 1 && $rights >= $user['rights']) {
    echo '<li><span class="gray">浏览器标识：</span> ' . $user['browser'] . '</li>';
    echo '<li><span class="gray">IP 地址：</span> <a href="../' . $admp . '/index.php?act=usr_search_ip&amp;ip=' . urlencode(ip_str($user['ip'])) . '">' . ip_str($user['ip']) . '</a></li>';
    if ($user['immunity'])
        echo '<li><span class="green"><b>免封禁保护</b></span></li>';
}
echo '</ul></p></div>';

if ($set_karma['on']) {
    echo '<div class="list2">';
    $exp = explode('|', $user['plus_minus']);
    if ($exp[0] > $exp[1]) {
        $karma = $exp[1] ? ceil($exp[0] / $exp[1]) : $exp[0];
        $images = $karma > 10 ? '2' : '1';
    } else if ($exp[1] > $exp[0]) {
        $karma = $exp[0] ? ceil($exp[1] / $exp[0]) : $exp[1];
        $images = $karma > 10 ? '-2' : '-1';
    } else {
        $images = 0;
    }
    echo '<table  width="100%"><tr><td width="22" valign="top"><img src="../images/k_' . $images . '.gif"/></td><td>';
    echo '<b>声望 (' . $user['karma'] . ')</b><div class="sub">
   <span class="green"><a href="karma.php?id=' . $id . '&amp;type=1">好评 (' . $exp[0] . ')</a></span> | <span class="red"><a href="karma.php?id=' . $id . '&amp;type=2">差评 (' . $exp[1] . ')</a></span>';
    if ($id) {
        if (!$datauser['karma_off'] && (!$user['rights'] || ($user['rights'] && !$set_karma['adm'])) && $user['ip'] !== $datauser['ip']) {
            $sum = db_query("SELECT SUM(`points`) FROM `karma_users` WHERE `user_id` = ? AND `time` >= ?", array ($user_id, $datauser['karma_time']))->fetchColumn();
            $count = db_query("SELECT COUNT(*) FROM `karma_users` WHERE `user_id` = ? AND `karma_user` = ? AND `time` > ?", array ($user_id, $id, $realtime - 86400))->fetchColumn();
            if ($datauser['postforum'] >= $set_karma['forum'] && $datauser['total_on_site'] >= $set_karma['karma_time'] && ($set_karma['karma_points'] - $sum) > 0 && !$count) {
                echo '<br /><a href="karma.php?act=user&amp;id=' . $id . '">进行评价</a>';
            }
        }
    } else {
        $total_karma = db_query("SELECT COUNT(*) FROM `karma_users` WHERE `karma_user` = ? AND `time` > " . ($realtime - 86400), array ($user_id))->fetchColumn();
        if ($total_karma > 0)
            echo '<br /><a href="karma.php?act=new">新评价</a> (' . $total_karma . ')';
    }
    echo '</div></td></tr></table></div>';
}

echo '<div class="menu">';
$out = '';
$req = db_query("select * from `gallery` where `type`='al' and `user`=1 and `avtor`=? LIMIT 1", array ($user['name']));
if ($req->rowCount()) {
    $res = $req->fetch();
    $out .= '<li><a href="../gallery/index.php?id=' . $res['id'] . '">个人相册</a></li>';
}
if (!empty($user['imname']))
    $out .= '<li><span class="gray">姓名：</span> ' . $user['imname'] . '</li>';
if (!empty($user['dayb']))
    $out .= '<li><span class="gray">出生日期：</span> ' . ($user['yearofbirth'] ? $user['yearofbirth'] . '年' : '') . $mesyac[$user['monthb']] . $user['dayb'] . '日</li>';
if (!empty($user['live']))
    $out .= '<li><span class="gray">城市：</span> ' . $user['live'] . '</li>';
if (!empty($user['about']))
    $out .= '<li><span class="gray">个人简介：<br /></span> ' . smileys(tags($user['about'])) . '</li>';
if (!empty($out)) {
    echo '<p><h3><img src="../images/contacts.png" width="16" height="16" class="left" />&nbsp;基本信息</h3><ul>';
    echo $out;
    echo '</ul></p>';
}
$out = '';
if (!empty($user['mibile']))
    $out .= '<li><span class="gray">手机号：</span> ' . $user['mibile'] . '</li>';
if (!empty($user['mail']) && (($id && $user['mailvis']) || !$id || $rights >= 7)) {
    $out .= '<li><span class="gray">电子邮箱：</span> ' . $user['mail'];
    $out .= ($user['mailvis'] ? '' : '<span class="gray"> [隐藏]</span>') . '</li>';
}
if ($user['qq'] !== '')
    $out .= '<li><span class="gray">QQ：</span> ' . htmlspecialchars($user['qq'], ENT_QUOTES, 'UTF-8') . '</li>';
if ($user['wechat'] !== '')
    $out .= '<li><span class="gray">微信号：</span> ' . htmlspecialchars($user['wechat'], ENT_QUOTES, 'UTF-8') . '</li>';
if (!empty($user['www']))
    $out .= '<li><span class="gray">个人网站：</span> ' . tags($user['www']) . '</li>';
if (!empty($out)) {
    echo '<p><h3><img src="../images/mail.png" width="16" height="16" class="left" />&nbsp;联系方式</h3><ul>';
    echo $out;
    echo '</ul></p>';
}
echo '<p><h3><img src="../images/rate.gif" width="16" height="16" class="left" />&nbsp;统计信息</h3><ul>';
if ($rights >= 7) {
    if (!$user['preg'] && empty($user['regadm']))
        echo '<li>等待审核注册</li>';
    elseif (!$user['preg'] && !empty($user['regadm']))
        echo '<li>注册已被 ' . $user['regadm'] . ' 拒绝</li>';
    elseif ($user['preg'] && !empty($user['regadm']))
        echo '<li>注册已由 ' . $user['regadm'] . ' 审核通过</li>';
    else
        echo '<li>自由注册</li>';
}
echo '<li><span class="gray">' . ($user['sex'] == 'm' ? '注册时间' : '注册时间') . '：</span> ' . date("Y-m-d", $user['datereg']) . '</li>';
echo '<li><span class="gray">' . ($user['sex'] == 'm' ? '在线时长' : '在线时长') . '：</span> ' . timecount($user['total_on_site']) . '</li>';
echo '<li><a href="my_stat.php?id=' . $user['id'] . '">活跃统计</a></li>';
echo '<li><a href="my_stat.php?act=forum' . ($id ? '&amp;id=' . $id : '') . '">最近发言</a></li>';
$ban = db_query("SELECT COUNT(*) FROM `cms_ban_users` WHERE `user_id` = ?", array ($user['id']))->fetchColumn();
if ($ban)
    echo '<li><a href="users_ban.php' . ($id && $id != $user_id ? '?id=' . $user['id'] : '') . '">违规记录</a>&nbsp;<span class="red">(' . $ban . ')</span></li>';
echo '</ul></p></div>';
echo '<div class="phdr">' . (!$id || $id == $user_id || $rights >= 7 ? '<a href="my_data.php' . ($id ? '?id=' . $id : '') . '">编辑资料</a>' : '&nbsp;');
if ($id && !$user['immunity'] && $id != $user_id && $rights > $user['rights']) {
    if ($rights >= 7)
        echo ' | ';
    echo '<a href="users_ban.php?act=ban&amp;id=' . $user['id'] . '">封禁</a>';
    if ($rights == 9)
        echo ' | <a href="../' . $admp . '/index.php?act=usr_del&amp;id=' . $user['id'] . '">删除</a><br/>';
}
echo '</div>';
if ($id && $id != $user_id) {
    echo '<p>';
    $contacts = db_query("select * from `privat` where me=? and cont=?", array ($login, $user['name']));
    $conts = $contacts->rowCount();
    if ($conts != 1)
        echo "<a href='cont.php?act=edit&amp;id=" . $id . "&amp;add=1&amp;token=" . csrf_token() . "'>添加到联系人</a><br/>";
    else
        echo "<a href='cont.php?act=edit&amp;id=" . $id . "&amp;token=" . csrf_token() . "'>从联系人中移除</a><br/>";
    $igns = db_query("select * from `privat` where me=? and ignor=?", array ($login, $user['name']));
    $ignss = $igns->rowCount();
    if ($ignss != 1) {
        if ($user['rights'] == 0) {
            echo "<a href='ignor.php?act=edit&amp;id=" . $id . "&amp;add=1&amp;token=" . csrf_token() . "'>加入黑名单</a><br/>";
        }
    } else {
        echo "<a href='ignor.php?act=edit&amp;id=" . $id . "&amp;token=" . csrf_token() . "'>移出黑名单</a><br/>";
    }
    echo '<a href="pradd.php?act=write&amp;adr=' . $user['id'] . '">发送私信</a></p>';
}

require_once('../incfiles/end.php');
?>