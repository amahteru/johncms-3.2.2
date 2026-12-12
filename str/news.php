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

define('_IN_JOHNCMS', 1);

$textl = '站点新闻';
$headmod = "news";
require_once ("../incfiles/core.php");
require_once ("../incfiles/head.php");

$do
    = isset ($_GET['do']) ? $_GET['do'] : '';
switch ($do
        ) {
        case 'add' :
            if ($rights >= 6) {
                echo '<div class="phdr">发布新闻</div>';
                $old = 20;
                if ($datauser['lastpost'] > ($realtime - $old)) {
                    echo '<p><b>防灌水限制！</b><br />发言过于频繁<br/>请等待 ' . $old . ' 秒<br/><br/><a href="news.php">返回</a></p>';
                    require_once ("../incfiles/end.php");
                    exit;
                }
                if (isset ($_POST['submit'])) {
                    if (empty ($_POST['name'])) {
                        echo "请输入标题<br/><a href='news.php?do=add'>重试</a><br/>";
                        require_once ("../incfiles/end.php");
                        exit;
                    }
                    if (empty ($_POST['text'])) {
                        echo "请输入正文内容<br/><a href='news.php?do=add'>重试</a><br/>";
                        require_once ("../incfiles/end.php");
                        exit;
                    }
                    $name = check($_POST['name']);
                    $text = trim($_POST['text']);
                    $rid = '';
                    if (!empty ($_POST['pf']) && ($_POST['pf'] != '0')) {
                        $pf = intval($_POST['pf']);
                        $rz = $_POST['rz'] ?? array ();
                        $arr = array();
                        $pr = db_query("SELECT * FROM `forum` WHERE `refid` = ? AND `type` = 'r'", array ($pf));
                        while ($pr1 = $pr->fetch()) {
                            $arr[] = $pr1['id'];
                        }
                        foreach ($rz as $v) {
                            if (in_array($v, $arr)) {
                                db_query("INSERT INTO `forum` SET
                            `refid` = ?,
                            `type` = 't',
                            `time` = ?,
                            `user_id` = ?,
                            `from` = ?,
                            `text` = ?", array ($v, $realtime, $user_id, $login, $name));
                                $rid = $db->lastInsertId();
                                db_query("INSERT INTO `forum` SET
                            `refid` = ?,
                            `type` = 'm',
                            `time` = ?,
                            `user_id` = ?,
                            `from` = ?,
                            `ip` = ?,
                            `soft` = ?,
                            `text` = ?", array ($rid, $realtime, $user_id, $login, $ipp, $agn, $text));
                            }
                        }
                    }
                    db_query("insert into `news` values(0,?,?,?,?,?)", array ($realtime, $login, $name, $text, $rid));
                    db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
                    echo "新闻发布成功。<p><a href='news.php'>继续</a></p>";
                }
                else {
                    echo '<form action="news.php?do=add" method="post">';
                    echo '<div class="menu"><u>标题</u><br/><input type="text" name="name"/></div>';
                    echo '<div class="menu"><u>正文</u><br/><textarea rows="4" name="text"></textarea></div>';
                    echo '<div class="menu"><u>选择用于讨论新闻的论坛版块</u><br/>';
                    $fr = db_query("SELECT * FROM `forum` WHERE `type` = 'f'");
                    echo '<input type="radio" name="pf" value="0" checked="checked" />不开启讨论<br />';
                    while ($fr1 = $fr->fetch()) {
                        echo "<input type='radio' name='pf' value='" . $fr1['id'] . "'/>$fr1[text]<select name='rz[]'>";
                        $pr = db_query("select * from `forum` where type='r' and refid= ?", array ($fr1['id']));
                        while ($pr1 = $pr->fetch()) {
                            echo '<option value="' . $pr1['id'] . '">' . $pr1['text'] . '</option>';
                        }
                        echo '</select><br/>';
                    }
                    echo '</div><div class="bmenu"><input type="submit" name="submit" value="确定"/></div></form><p><a href="news.php">返回新闻列表</a></p>';
                }
            }
            else {
                header("location: news.php");
            }
            break;

        case 'edit' :
        if ($rights >= 6) {
            echo '<div class="phdr">编辑新闻</div>';
            if (empty ($_GET['id'])) {
                echo "错误！<br/><a href='news.php'>返回新闻列表</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            if (isset ($_POST['submit'])) {
                if (empty ($_POST['name'])) {
                    echo "请输入标题<br/><a href='news.php?do=edit&amp;id=" . $id . "'>重试</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                if (empty ($_POST['text'])) {
                    echo "请输入正文内容<br/><a href='news.php?do=edit&amp;id=" . $id . "'>重试</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                $name = check($_POST['name']);
                $text = trim($_POST['text']);
                db_query("UPDATE `news` SET
			`name` = ?,
			`text` = ?
			WHERE `id` = ?", array ($name, $text, $id));
                echo '<p>新闻已更新。<br /><a href="news.php">继续</a></p>';
            }
            else {
                $req = db_query("SELECT * FROM `news` WHERE `id` = ?", array ($id));
                $res = $req->fetch();
                echo '<form action="news.php?do=edit&amp;id=' . $id . '" method="post">标题：<br/><input type="text" name="name" value="' . $res['name'] . '"/><br/>正文：<br/><textarea cols="30" rows="5" name="text">' .
                htmlentities($res['text'], ENT_QUOTES, 'UTF-8') . '</textarea><br/><input type="submit" name="submit" value="确定"/></form><p><a href="news.php">返回新闻列表</a></p>';
            }
        }
        else {
            header("location: news.php");
        }
        break;

    case 'clean' :
        if ($rights >= 7) {
            echo '<div class="phdr">清理新闻</div>';
            if (isset ($_POST['submit'])) {
                $cl = isset ($_POST['cl']) ? intval($_POST['cl']) : '';
                switch ($cl) {
                    case '1' :
                        db_query("DELETE FROM `news` WHERE `time`<=?", array ($realtime - 604800));
                        db_query("OPTIMIZE TABLE `news`");
                        echo '<p>已删除 1 周前的所有新闻。</p><p><a href="news.php">返回新闻列表</a></p>';
                        break;

                    case '2' :
                        db_query("TRUNCATE TABLE `news`");
                        echo '<p>已删除所有新闻。</p><p><a href="news.php">返回新闻列表</a></p>';
                        break;

                    default :
                        db_query("DELETE FROM `news` WHERE `time`<=?", array ($realtime - 2592000));
                        db_query("OPTIMIZE TABLE `news`");
                        echo '<p>已删除 1 个月前的所有新闻。</p><p><a href="news.php">返回新闻列表</a></p>';
                }
            }
            else {
                echo '<p><u>清理范围：</u>';
                echo '<form id="clean" method="post" action="news.php?do=clean">';
                echo '<input type="radio" name="cl" value="0" checked="checked" />1 个月前<br />';
                echo '<input type="radio" name="cl" value="1" />1 周前<br />';
                echo '<input type="radio" name="cl" value="2" />清空全部<br />';
                echo '<input type="submit" name="submit" value="清理" />';
                echo '</form></p>';
                echo '<p><a href="news.php">取消</a></p>';
            }
        }
        else {
            header("location: news.php");
        }
        break;

    case 'del' :
        if ($rights >= 6) {
            echo '<div class="phdr">删除新闻</div>';
            if (isset ($_GET['yes']) && csrf_check()) {
                db_query("DELETE FROM `news` WHERE `id` = ? LIMIT 1", array ($id));
                echo '<p>新闻已删除！<br/><a href="news.php">返回新闻列表</a></p>';
            }
            else {
                echo '<p>确定要删除这条新闻吗？<br/><a href="news.php?do=del&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">是</a> | <a href="news.php">否</a></p>';
            }
        }
        else {
            header("location: news.php");
        }
        break;

    default :
        echo '<div class="phdr">站点新闻</div>';
        $req = db_query("SELECT COUNT(*) FROM `news`");
        $total = $req->fetchColumn();
        $req = db_query("SELECT * FROM `news` ORDER BY `time` DESC LIMIT " . $start . "," . $kmess . "");
        $i = 0;
        while ($nw1 = $req->fetch()) {
            echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
            $text = $nw1['text'];
            $text = htmlentities($text, ENT_QUOTES, 'UTF-8');
            $text = str_replace("\r\n", "<br/>", $text);
            $text = tags($text);
            if ($set_user['smileys'])
                $text = smileys($text, 1);
            $vr = $nw1['time'] + $set_user['sdvig'] * 3600;
            $vr1 = date("Y-m-d H:i", $vr);
            echo '<b>' . $nw1['name'] . '</b><br/>' . $text . '<div class="func"><font color="#999999">发布者：' . $nw1['avt'] . ' (' . $vr1 . ')</font><br/>';
            if ($nw1['kom'] != 0 && $nw1['kom'] != "") {
                $mes = db_query("SELECT COUNT(*) FROM `forum` WHERE `type` = 'm' AND `refid` = ?", array ($nw1['kom']));
                $komm = $mes->fetchColumn() - 1;
                if ($komm >= 0)
                    echo '<a href="../forum/?id=' . $nw1['kom'] . '">在论坛讨论 (' . $komm . ')</a><br/>';
            }
            if ($rights >= 6) {
                echo '<a href="news.php?do=edit&amp;id=' . $nw1['id'] . '">编辑</a> | <a href="news.php?do=del&amp;id=' . $nw1['id'] . '">删除</a>';
            }
            echo '</div></div>';
            ++$i;
        }
        echo '<div class="phdr">总计：&nbsp;' . $total . '</div>';
        echo '<p>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('news.php?', $start, $total, $kmess) . '</p>';
            echo '<p><form action="news.php" method="get"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
        }
        echo '</p>';
        if ($rights >= 6) {
            echo '<p><a href="news.php?do=add">发布新闻</a>';
            if ($rights >= 7)
                echo '<br /><a href="news.php?do=clean">清理新闻</a>';
            echo '</p>';
        }
}

require_once ("../incfiles/end.php");

?>