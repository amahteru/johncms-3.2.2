<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS v.1.1.0                     30.05.2008                             //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@gazenwagen.com                  //
// Олег Касьянов aka AlkatraZ          alkatraz@gazenwagen.com                //
//                                                                            //
// Плагиат и удаление копирайтов заруганы на ближайших родственников!!!       //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNADM') or die('禁止直接访问');

if ($rights < 9) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}

    switch ($mod) {
    case 'new':
        echo '<div class="phdr"><b>封禁 IP</b></div>';
        if (isset($_POST['submit'])) {
            $error = array();
            $ip = isset($_POST['ip']) ? trim($_POST['ip']) : '';
            $ban_term = isset($_POST['term']) ? intval($_POST['term']) : 1;
            $ban_url = isset($_POST['url']) ? htmlentities(trim($_POST['url']), ENT_QUOTES, 'UTF-8') : '';
            $reason = isset($_POST['reason']) ? htmlentities(trim($_POST['reason']), ENT_QUOTES, 'UTF-8') : '';
            if (empty($ip)) {
                echo '<p>错误！<br />未输入 IP 地址<br /><a href="index.php?act=sys_ipban&amp;mod=new">返回</a></p>';
                require_once("../incfiles/end.php");
                exit;
            }

            $range = ip_range($ip);
            if ($range)
                list($ip1, $ip2) = $range;
            else
                $error[] = 'IP 地址格式无效';

            if (!$error) {
                $req = db_query("SELECT * FROM `cms_ban_ip` WHERE (? BETWEEN `ip1` AND `ip2`) OR (? BETWEEN `ip1` AND `ip2`) OR (`ip1` >= ? AND `ip2` <= ?)", array ($ip1, $ip2, $ip1, $ip2));
                $total = $req->rowCount();
                if ($total > 0) {
                    echo '<div class="rmenu"><p>以下记录与您输入的 IP 地址存在冲突</p></div>';
                    $i = 0;
                    while ($res = $req->fetch()) {
                        echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                        $ip = ip_range_str($res['ip1'], $res['ip2']);
                        echo '<a href="index.php?act=sys_ipban&amp;mod=detail&amp;id=' . $res['id'] . '">' . $ip . '</a>';
                        switch ($res['ban_type']) {
                            case 2:
                                echo ' 重定向';
                                break;

                            case 3:
                                echo ' 禁止注册';
                                break;

                            default:
                                echo ' <b>拦截访问</b>';
                        }
                        echo '</div>';
                        ++$i;
                    }
                    echo '<div class="phdr">总计：' . $total . '</div>';
                    echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">管理面板</a></p>';
                    require_once("../incfiles/end.php");
                    exit;
                }
                if (strcmp($ipl, $ip1) >= 0 && strcmp($ipl, $ip2) <= 0)
                    $error[] = '您自己的 IP 地址落在该范围内';
            }
            if (!$error) {
                echo '<form action="index.php?act=sys_ipban&amp;mod=insert" method="post">';
                echo '<div class="gmenu">请核对您输入的信息</div>';
                if ($ip1 === $ip2)
                    echo '<div class="menu"><p><u>封禁 IP 地址</u><br /><b>' . ip_str($ip1) . '</b></p>';
                else
                    echo '<div class="menu"><p><u>封禁 IP 地址段</u><br />[<b>' . ip_str($ip1) . '</b>] - [<b>' . ip_str($ip2) . '</b>]</p>';
                echo '<p><u>封禁类型</u><br />';
                switch ($ban_term) {
                    case 2:
                        echo '重定向</p><p><u>重定向地址</u><br />' . (empty($ban_url) ? '默认' : $ban_url);
                        break;

                    case 3:
                        echo '禁止注册';
                        break;

                    default:
                        echo '拦截访问';
                }
                echo '</p><p><u>封禁原因</u><br />' . (empty($reason) ? '未填写' : $reason) . '</p>';
                echo '<input type="hidden" value="' . $ip1 . '" name="ip1" />';
                echo '<input type="hidden" value="' . $ip2 . '" name="ip2" />';
                echo '<input type="hidden" value="' . $ban_term . '" name="term" />';
                echo '<input type="hidden" value="' . $ban_url . '" name="url" />';
                echo '<input type="hidden" value="' . $reason . '" name="reason" />';
                echo '</div><div class="bmenu"><input type="submit" name="submit" value="确认封禁"/></div>';
                echo '</form>';
                echo '<p><a href="index.php?act=sys_ipban">取消</a><br /><a href="index.php">管理面板</a></p>';
            } else {
                echo display_error($error, '<a href="index.php?act=sys_ipban&amp;mod=new">返回</a>');
            }
        } else {
            echo '<form action="index.php?act=sys_ipban&amp;mod=new" method="post">';
            echo '<div class="menu"><u>输入 IP 地址</u><p>';
            echo '<input type="text" name="ip"/><br />';
            echo '<small>支持封禁单个地址、地址段或按掩码封禁。示例：<br />';
            echo '<font color="#FF0000">10.5.7.1</font> - 封禁单个地址<br />';
            echo '<font color="#FF0000">2001:db8::1</font> - 封禁单个 IPv6 地址<br />';
            echo '<font color="#FF0000">10.5.7.1-10.5.7.100</font> - 按地址段封禁<br />';
            echo '<font color="#FF0000">10.5.*.*</font> - 按 IPv4 掩码封禁整个子网<br />';
            echo '<font color="#FF0000">2001:db8::/48</font>、<font color="#FF0000">10.5.0.0/16</font> - 按 CIDR 网段封禁';
            echo '</small></p></div>';
            echo '<div class="menu"><u>封禁类型</u><p>';
            echo '<input name="term" type="radio" value="1" checked="checked" />拦截访问<br />';
            echo '<input name="term" type="radio" value="3" />禁止注册<br />';
            echo '<input name="term" type="radio" value="2" />重定向<br /></p>';
            echo '<p><u>重定向 URL</u><br /><small>选填项</small><br />';
            echo '<input type="text" name="url"/><br />';
            echo '<small>请按 http://url.com 格式输入地址</small></p></div>';
            echo '<div class="menu"><u>封禁原因</u><br /><p><small>选填项</small><br />';
            echo '<textarea cols="20" rows="4" name="reason"></textarea></p></div>';
            echo '<div class="bmenu"><input type="submit" name="submit" value="封禁"/></div>';
            echo '</form>';
            echo '<p><a href="index.php?act=sys_ipban">取消</a><br /><a href="index.php">管理面板</a></p>';
        }
        break;

    case 'insert':
        $ip1 = isset($_POST['ip1']) && preg_match('/^[0-9a-f]{32}$/', $_POST['ip1']) ? $_POST['ip1'] : '';
        $ip2 = isset($_POST['ip2']) && preg_match('/^[0-9a-f]{32}$/', $_POST['ip2']) ? $_POST['ip2'] : '';
        $ban_term = isset($_POST['term']) ? intval($_POST['term']) : 1;
        $ban_url = isset($_POST['url']) ? trim($_POST['url']) : '';
        $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';
        if (!$ip1 || !$ip2) {
            echo '<p>错误！<br />未指定 IP 地址<br /><a href="index.php">管理面板</a></p>';
            require_once("../incfiles/end.php");
            exit;
        }
        db_query("INSERT INTO `cms_ban_ip` SET
        `ip1` = ?,
        `ip2` = ?,
        `ban_type` = ?,
        `link` = ?,
        `who` = ?,
        `reason` = ?,
        `date` = ?", array ($ip1, $ip2, $ban_term, check($ban_url), $login, check($reason), $realtime));
        echo '<p>封禁记录已添加到数据库。</p>';
        echo '<p><a href="index.php?act=sys_ipban">继续</a><br /><a href="index.php">管理面板</a></p>';
        break;

    case 'clear':
        if (isset($_GET['yes']) && csrf_check()) {
            db_query("TRUNCATE TABLE `cms_ban_ip`");
            echo '<p>IP 封禁表已清空。<br />所有 IP 地址均已解封。</p>';
            echo '<p><a href="index.php?act=sys_ipban">继续</a><br /><a href="index.php">管理面板</a></p>';
        } else {
            echo '<p><b>注意！</b><br />IP 封禁表将被清空。<br />确定要解封所有 IP 地址吗？</p>';
            echo '<p><a href="index.php?act=sys_ipban">取消</a><br /><a href="index.php?act=sys_ipban&amp;mod=clear&amp;yes=yes&amp;token=' . csrf_token() . '">是，全部解封</a></p><p><a href="index.php">管理面板</a></p>';
        }
        break;

    case 'detail':
        echo '<div class="phdr">已封禁的 IP</div>';
        if ($id) {
            $req = db_query("SELECT * FROM `cms_ban_ip` WHERE `id` = ? LIMIT 1", array ($id));
            $ip = '';
        } elseif (isset($_POST['ip'])) {
            $ip = ip_hex($_POST['ip']);
            if ($ip === false) {
                echo '<p>错误！<br />IP 地址格式无效<br /><a href="index.php">管理面板</a></p>';
                require_once("../incfiles/end.php");
                exit;
            }
            $req = db_query("SELECT * FROM `cms_ban_ip` WHERE ? BETWEEN `ip1` AND `ip2` LIMIT 1", array ($ip));
        } else {
            echo '<p>错误！<br /><a href="index.php">管理面板</a></p>';
            require_once("../incfiles/end.php");
            exit;
        }
        if ($req->rowCount() != 1) {
            echo '<p>数据库中没有该地址的记录。</p>';
            echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">管理面板</a></p>';
            require_once("../incfiles/end.php");
            exit;
        } else {
            $res = $req->fetch();
            $ip = '<b>' . ip_range_str($res['ip1'], $res['ip2']) . '</b>';
            echo '<div class="rmenu"><p>' . $ip . '</p></div>';
            echo '<div class="menu"><p><u>封禁类型</u><br />';
            switch ($res['ban_type']) {
                case 2:
                    echo ' 链接重定向。';
                    break;

                case 3:
                    echo ' 禁止注册。';
                    break;

                default:
                    echo ' 拦截站点访问。';
            }
            if ($res['ban_type'] == 2)
                echo '<br />重定向地址：' . $res['link'];
            echo '</p><p><u>原因</u><br />' . (empty($res['reason']) ? '未填写' : $res['reason']) . '</p></div>';
            echo '<div class="menu">操作人：<b>' . $res['who'] . '</b><br />';
            echo '日期：<b>' . date('Y-m-d', $res['date']) . '</b><br />';
            echo '时间：<b>' . date('H:i:s', $res['date']) . '</b></div>';
            echo '<div class="phdr"><a href="index.php?act=sys_ipban&amp;mod=del&amp;id=' . $res['id'] . '">解封</a></div>';
            echo '<p><a href="index.php?act=sys_ipban">返回列表</a><br /><a href="index.php">管理面板</a></p>';
        }
        break;

    case 'del':
        if ($id) {
            if (isset($_GET['yes']) && csrf_check()) {
                db_query("DELETE FROM `cms_ban_ip` WHERE `id`=? LIMIT 1", array ($id));
                db_query("OPTIMIZE TABLE `cms_ban_ip`");
                echo '<p>封禁记录已从数据库中删除</p>';
                echo '<p><a href="index.php?act=sys_ipban">继续</a><br /><a href="index.php">管理面板</a></p>';
            } else {
                $req = db_query("SELECT * FROM `cms_ban_ip` WHERE `id`=? LIMIT 1", array ($id));
                if ($req->rowCount() != 1) {
                    echo '<p>数据库中没有该地址的记录。</p>';
                    echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">管理面板</a></p>';
                    require_once("../incfiles/end.php");
                    exit;
                } else {
                    echo '<p>确定要解封该地址吗？</p>';
                    echo '<p><a href="index.php?act=sys_ipban&amp;mod=del&amp;id=' . $id . '&amp;yes=yes&amp;token=' . csrf_token() . '">解封</a><br /><a href="index.php?act=sys_ipban&amp;mod=detail&amp;id=' . $id . '">取消</a></p>';
                }
            }
        }
        break;

    case 'search':
        echo '<div class="phdr"><b>搜索已封禁的 IP 地址</b></div>';
        echo '<form action="index.php?act=sys_ipban&amp;mod=detail" method="post">';
        echo '<div class="menu"><u>输入 IP 地址</u>';
        echo '<p><input type="text" name="ip"/></p></div>';
        echo '<div class="bmenu"><input type="submit" name="submit" value="搜索"/></div>';
        echo '</form>';
        echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">管理面板</a></p>';
        break;

    default:
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | IP 封禁</div>';
        $req = db_query("SELECT COUNT(*) FROM `cms_ban_ip`");
        $total = $req->fetchColumn();
        if ($total > 0) {
            $start = isset($_GET['page']) ? $page * $kmess - $kmess : $start;
            $req = db_query("SELECT * FROM `cms_ban_ip` ORDER BY `id` ASC LIMIT " . $start . "," . $kmess . "");
            $i = 0;
            while ($res = $req->fetch()) {
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                $ip = ip_range_str($res['ip1'], $res['ip2']);
                echo '<a href="index.php?act=sys_ipban&amp;mod=detail&amp;id=' . $res['id'] . '">' . $ip . '</a>';
                switch ($res['ban_type']) {
                    case 2:
                        echo ' 重定向';
                        break;

                    case 3:
                        echo ' 禁止注册';
                        break;

                    default:
                        echo ' <b>拦截访问</b>';
                }
                echo '</div>';
                ++$i;
            }
        } else {
            echo '<div class="menu">列表为空</div>';
        }
        echo '<div class="rmenu"><form action="index.php?act=sys_ipban&amp;mod=new" method="post"><input type="submit" name="" value="封禁 IP" /></form></div>';
        echo '<div class="phdr">总计：' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=sys_ipban&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php?act=sys_ipban" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
        }
        echo '<p>';
        if ($total > 0)
            echo '<a href="index.php?act=sys_ipban&amp;mod=search">搜索记录</a><br /><a href="index.php?act=sys_ipban&amp;mod=clear">解封所有 IP</a><br />';
        echo '<a href="index.php">管理面板</a></p>';
}

?>