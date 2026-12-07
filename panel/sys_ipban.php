<?php

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights < 9)
    die('Error: restricted access');

    switch ($mod) {
    case 'new':
        echo '<div class="phdr"><b>封禁 IP</b></div>';
        if (isset($_POST['submit'])) {
            $error = '';
            $ip = isset($_POST['ip']) ? trim($_POST['ip']) : '';
            $ban_term = isset($_POST['term']) ? intval($_POST['term']) : 1;
            $ban_url = isset($_POST['url']) ? htmlentities(trim($_POST['url']), ENT_QUOTES, 'UTF-8') : '';
            $reason = isset($_POST['reason']) ? htmlentities(trim($_POST['reason']), ENT_QUOTES, 'UTF-8') : '';
            if (empty($ip)) {
                echo '<p>错误！<br />未输入地址 IP<br /><a href="index.php?act=sys_ipban&amp;mod=new">返回</a></p>';
                require_once("../incfiles/end.php");
                exit;
            }

            if (strstr($ip, '-')) {
                $mode = 1;
                $array = explode('-', $ip);
                $ip = trim($array[0]);
                if (!ip_valid($ip))
                    $error[] = '第一个地址输入有误';
                else
                    $ip1 = ip2long($ip);
                $ip = trim($array[1]);
                if (!ip_valid($ip))
                    $error[] = '第二个地址输入有误';
                else
                    $ip2 = ip2long($ip);
            } elseif (strstr($ip, '*')) {
                $mode = 2;
                $array = explode('.', $ip);
                for ($i = 0; $i < 4; $i++) {
                    if (!isset($array[$i]) || $array[$i] == '*') {
                        $ipt1[$i] = '0';
                        $ipt2[$i] = '255';
                    } elseif (is_numeric($array[$i]) && $array[$i] >= 0 && $array[$i] <= 255) {
                        $ipt1[$i] = $array[$i];
                        $ipt2[$i] = $array[$i];
                    } else {
                        $error = '地址输入有误';
                    }
                    $ip1 = ip2long($ipt1[0] . '.' . $ipt1[1] . '.' . $ipt1[2] . '.' . $ipt1[3]);
                    $ip2 = ip2long($ipt2[0] . '.' . $ipt2[1] . '.' . $ipt2[2] . '.' . $ipt2[3]);
                }
            } else {
                $mode = 3;
                if (!ip_valid($ip)) {
                    $error = '地址输入有误';
                } else {
                    $ip1 = ip2long($ip);
                    $ip2 = $ip1;
                }
            }

            if (!$error) {
                $req = db_query("SELECT * FROM `cms_ban_ip` WHERE (? BETWEEN `ip1` AND `ip2`) OR (? BETWEEN `ip1` AND `ip2`) OR (`ip1` >= ? AND `ip2` <= ?)", array ($ip1, $ip2, $ip1, $ip2));
                $total = $req->rowCount();
                if ($total > 0) {
                    echo '<div class="rmenu"><p>以下记录与您输入的地址冲突 IP</p></div>';
                    while ($res = $req->fetch()) {
                        echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                        $ip = $res['ip1'] == $res['ip2'] ? long2ip($res['ip1']) : long2ip($res['ip1']) . ' - ' . long2ip($res['ip2']);
                        echo '<a href="index.php?act=sys_ipban&amp;mod=detail&amp;id=' . $res['id'] . '">' . $ip . '</a>';
                        switch ($res['ban_type']) {
                            case 2:
                                echo ' 跳转';
                                break;

                            case 3:
                                echo ' 注册';
                                break;

                            default:
                                echo ' <b>封禁</b>';
                        }
                        echo '</div>';
                        ++$i;
                    }
                    echo '<div class="phdr">共计： ' . $total . '</div>';
                    echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">管理面板</a></p>';
                    require_once("../incfiles/end.php");
                    exit;
                }
            }
            if ($ipl >= $ip1 && $ipl <= $ip2)
                $error = '您自己的地址 IP 在范围内';
            if (!$error) {
                echo '<form action="index.php?act=sys_ipban&amp;mod=insert" method="post">';
                echo '<div class="gmenu">请检查输入的数据是否正确</div>';
                switch ($mode) {
                    case 1:
                        echo '<div class="menu"><p><u>封禁地址段</u><br />[<b>' . long2ip($ip1) . '</b>] - [<b>' . long2ip($ip2) . '</b>]</p>';
                        break;

                    case 2:
                        echo '<div class="menu"><p><u>按您输入的掩码，将封禁以下地址段</u><br />[<b>' . long2ip($ip1) . '</b>] - [<b>' . long2ip($ip2) . '</b>]</p>';
                        break;

                    default:
                        echo '<div class="menu"><p><u>封禁地址</u><br /><b>' . long2ip($ip1) . '</b></p>';
                }
                echo '<p><u>封禁类型</u><br />';
                switch ($ban_term) {
                    case 2:
                        echo '跳转</p><p><u>跳转地址</u><br />' . (empty($ban_url) ? '默认' : $ban_url);
                        break;

                    case 3:
                        echo '禁止注册';
                        break;

                    default:
                        echo '封禁';
                }
                echo '</p><p><u>原因</u><br />' . (empty($reason) ? '未注明' : $reason) . '</p>';
                echo '<input type="hidden" value="' . $ip1 . '" name="ip1" />';
                echo '<input type="hidden" value="' . $ip2 . '" name="ip2" />';
                echo '<input type="hidden" value="' . $ban_term . '" name="term" />';
                echo '<input type="hidden" value="' . $ban_url . '" name="url" />';
                echo '<input type="hidden" value="' . $reason . '" name="reason" />';
                echo '</div><div class="bmenu"><input type="submit" name="submit" value="封禁"/></div>';
                echo '</form>';
                echo '<p><a href="index.php?act=sys_ipban">取消</a><br /><a href="index.php">管理面板</a></p>';
            } else {
                echo display_error($error, '<a href="index.php?act=sys_ipban&amp;mod=new">返回</a></');
            }
        } else {
            echo '<form action="index.php?act=sys_ipban&amp;mod=new" method="post">';
            echo '<div class="menu"><u>请输入 IP 地址</u><p>';
            echo '<input type="text" name="ip"/><br />';
            echo '<small>可以封禁单个地址、地址段或按掩码封禁。示例：<br />';
            echo '<font color="#FF0000">10.5.7.1</font> - 封禁单个地址<br />';
            echo '<font color="#FF0000">10.5.7.1-10.5.7.100</font> - 按地址段封禁。<br />';
            echo '注意！地址段中不能使用掩码符号 *<br />';
            echo '<font color="#FF0000">10.5.*.*</font> - 按掩码封禁。将封禁整个子网，从地址 0 到 255';
            echo '</small></p></div>';
            echo '<div class="menu"><u>封禁类型</u><p>';
            echo '<input name="term" type="radio" value="1" checked="checked" />封禁<br />';
            echo '<input name="term" type="radio" value="3" />禁止注册<br />';
            echo '<input name="term" type="radio" value="2" />跳转<br /></p>';
            echo '<p><u>URL 跳转</u><br /><small>选填项</small><br />';
            echo '<input type="text" name="url"/><br />';
            echo '<small>地址格式为 http://url.com</small></p></div>';
            echo '<div class="menu"><u>封禁原因</u><br /><p><small>选填项</small><br />';
            echo '<textarea cols="20" rows="4" name="reason"></textarea></p></div>';
            echo '<div class="bmenu"><input type="submit" name="submit" value="封禁"/></div>';
            echo '</form>';
            echo '<p><a href="index.php?act=sys_ipban">取消</a><br /><a href="index.php">管理面板</a></p>';
        }
        break;

    case 'insert':
        $ip1 = isset($_POST['ip1']) ? intval($_POST['ip1']) : '';
        $ip2 = isset($_POST['ip2']) ? intval($_POST['ip2']) : '';
        $ban_term = isset($_POST['term']) ? intval($_POST['term']) : 1;
        $ban_url = isset($_POST['url']) ? trim($_POST['url']) : '';
        $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';
        if (!$ip1 || !$ip2) {
            echo '<p>错误！<br />地址 IP 未注明<br /><a href="index.php">管理面板</a></p>';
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
        echo '<p>封禁已加入数据库。</p>';
        echo '<p><a href="index.php?act=sys_ipban">继续</a><br /><a href="index.php">管理面板</a></p>';
        break;

    case 'clear':
        if (isset($_GET['yes'])) {
            db_query("TRUNCATE TABLE `cms_ban_ip`");
            echo '<p>列表 IP 封禁记录已清空。<br />已解封所有地址。</p>';
            echo '<p><a href="index.php?act=sys_ipban">继续</a><br /><a href="index.php">管理面板</a></p>';
        } else {
            echo '<p><b>注意！</b><br />列表 IP 封禁记录将被清空。<br />确定要解封所有地址吗 IP?</p>';
            echo '<p><a href="index.php?act=sys_ipban">取消</a><br /><a href="index.php?act=sys_ipban&amp;mod=clear&amp;yes=yes">是，全部解封</a></p><p><a href="index.php">管理面板</a></p>';
        }
        break;

    case 'detail':
        echo '<div class="phdr">已封禁的 IP</div>';
        if ($id) {
            $req = db_query("SELECT * FROM `cms_ban_ip` WHERE `id` = ? LIMIT 1", array ($id));
            $ip = '';
        } elseif (isset($_POST['ip'])) {
            $ip = ip2long($_POST['ip']);
            if (!$ip) {
                echo '<p>错误！<br />地址 IP 输入有误<br /><a href="index.php">返回管理后台</a></p>';
                require_once("../incfiles/end.php");
                exit;
            }
            $req = db_query("SELECT * FROM `cms_ban_ip` WHERE ? BETWEEN `ip1` AND `ip2` LIMIT 1", array ($ip));
        } else {
            echo '<p>错误！<br /><a href="index.php">返回管理后台</a></p>';
            require_once("../incfiles/end.php");
            exit;
        }
        if ($req->rowCount() != 1) {
            echo '<p>数据库中没有该地址。</p>';
            echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">返回管理后台</a></p>';
            require_once("../incfiles/end.php");
            exit;
        } else {
            $res = $req->fetch();
            $ip = $res['ip1'] == $res['ip2'] ? '<b>' . long2ip($res['ip1']) . '</b>' : '[<b>' . long2ip($res['ip1']) . '</b>] - [<b>' . long2ip($res['ip2']) . '</b>]';
            echo '<div class="rmenu"><p>' . $ip . '</p></div>';
            echo '<div class="menu"><p><u>封禁类型</u><br />';
            switch ($res['ban_type']) {
                case 2:
                    echo ' 按链接跳转。';
                    break;

                case 3:
                    echo ' 禁止注册。';
                    break;

                default:
                    echo ' 禁止访问网站。';
            }
            if ($res['ban_type'] == 2)
                echo '<br />跳转： ' . $res['link'];
            echo '</p><p><u>原因</u><br />' . (empty($res['reason']) ? '未注明' : $res['reason']) . '</p></div>';
            echo '<div class="menu">封禁者： <b>' . $res['who'] . '</b><br />';
            echo '日期： <b>' . date('d.m.Y', $res['date']) . '</b><br />';
            echo '时间： <b>' . date('H:i:s', $res['date']) . '</b></div>';
            echo '<div class="phdr"><a href="index.php?act=sys_ipban&amp;mod=del&amp;id=' . $res['id'] . '">解除封禁</a></div>';
            echo '<p><a href="index.php?act=sys_ipban">返回列表</a><br /><a href="index.php">管理面板</a></p>';
        }
        break;

    case 'del':
        if ($id) {
            if (isset($_GET['yes'])) {
                db_query("DELETE FROM `cms_ban_ip` WHERE `id`=? LIMIT 1", array ($id));
                db_query("OPTIMIZE TABLE `cms_ban_ip`");
                echo '<p>封禁已从数据库删除</p>';
                echo '<p><a href="index.php?act=sys_ipban">继续</a><br /><a href="index.php">管理面板</a></p>';
            } else {
                $req = db_query("SELECT * FROM `cms_ban_ip` WHERE `id`=? LIMIT 1", array ($id));
                if ($req->rowCount() != 1) {
                    echo '<p>数据库中没有该地址。</p>';
                    echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">管理面板</a></p>';
                    require_once("../incfiles/end.php");
                    exit;
                } else {
                    echo '<p>确定要解封这个地址吗？</p>';
                    echo '<p><a href="index.php?act=sys_ipban&amp;mod=del&amp;id=' . $id . '&amp;yes=yes">解除封禁</a><br /><a href="index.php?act=sys_ipban&amp;mod=detail&amp;id=' . $id . '">取消</a></p>';
                }
            }
        }
        break;

    case 'search':
        echo '<div class="phdr"><b>查找已封禁地址 IP</b></div>';
        echo '<form action="index.php?act=sys_ipban&amp;mod=detail" method="post">';
        echo '<div class="menu"><u>请输入 IP 地址</u>';
        echo '<p><input type="text" name="ip"/></p></div>';
        echo '<div class="bmenu"><input type="submit" name="submit" value="搜索"/></div>';
        echo '</form>';
        echo '<p><a href="index.php?act=sys_ipban">返回</a><br /><a href="index.php">管理面板</a></p>';
        break;

    default:
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 封禁按 IP</div>';
        $req = db_query("SELECT COUNT(*) FROM `cms_ban_ip`");
        $total = $req->fetchColumn();
        if ($total > 0) {
            $start = isset($_GET['page']) ? $page * $kmess - $kmess : $start;
            $req = db_query("SELECT * FROM `cms_ban_ip` ORDER BY `id` ASC LIMIT " . $start . "," . $kmess . "");
            while ($res = $req->fetch()) {
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                $ip = $res['ip1'] == $res['ip2'] ? long2ip($res['ip1']) : long2ip($res['ip1']) . ' - ' . long2ip($res['ip2']);
                echo '<a href="index.php?act=sys_ipban&amp;mod=detail&amp;id=' . $res['id'] . '">' . $ip . '</a>';
                switch ($res['ban_type']) {
                    case 2:
                        echo ' 跳转';
                        break;

                    case 3:
                        echo ' 注册';
                        break;

                    default:
                        echo ' <b>封禁</b>';
                }
                echo '</div>';
                ++$i;
            }
        } else {
            echo '<div class="menu">列表为空</div>';
        }
        echo '<div class="rmenu"><form action="index.php?act=sys_ipban&amp;mod=new" method="post"><input type="submit" name="" value="封禁 IP" /></form></div>';
        echo '<div class="phdr">共计： ' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=sys_ipban&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php?act=sys_ipban" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
        }
        echo '<p>';
        if ($total > 0)
            echo '<a href="index.php?act=sys_ipban&amp;mod=search">在数据库中查找</a><br /><a href="index.php?act=sys_ipban&amp;mod=clear">全部解封 IP</a><br />';
        echo '<a href="index.php">管理面板</a></p>';
}

?>