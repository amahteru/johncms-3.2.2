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

defined('_IN_JOHNCMS') or die('Error:restricted access');

$type = db_query("SELECT * FROM `chat` WHERE `id`= ? LIMIT 1", array ($id));
$type1 = $type->fetch();
$tip = $type1['type'] ?? null;
switch ($tip) {
    case "r" :
        if ($type1['dpar'] != "in") {
            $_SESSION['intim'] = "";
        }
        if ($type1['dpar'] == "in") {
            if (empty ($_SESSION['intim'])) {
                require_once ("../incfiles/head.php");
                echo "<form action='index.php?act=pass&amp;id=" . $id .
                "' method='post'><br/>密码（最多 10 位）：<br/><input type='text' name='parol' size='10' maxlength='10'/><input type='submit' name='submit' value='Ok!'/></form><p><a href='index.php'>返回大厅</a></p>";
                require_once ("../incfiles/end.php");
                exit;
            }
        }
        if ($type1['dpar'] == "vik") {
            $prvik = db_query("select * from `chat` where dpar='vop' and type='m'");
            $prvik1 = $prvik->rowCount();
            if ($prvik1 == "0") {
                db_query("INSERT INTO `chat` VALUES(
'0', ?,'', 'm', ?,'智多星','','vop','问答开始', '127.0.0.1', 'Nokia3310','','5')", array ($id, $realtime));
            }
            $protv = db_query("select * from `chat` where dpar='vop' and type='m' order by time desc");
            while ($protv1 = $protv->fetch()) {
                $prr[] = $protv1['id'];
            }
            $pro = db_query("select * from `chat` where dpar='vop' and type='m' and id=?", array ($prr[0]));
            $prov = $pro->fetch();
            $prr = array();

            if ($prov['otv'] == "2" && $prov['time'] < intval($realtime - 50))

                {
                $vopr = db_query("select * from `vik` where id=?", array ($prov['realid']));
                $vopr1 = $vopr->fetch();
                $ans = $vopr1['otvet'];
                $b = mb_strlen($ans);
                if ($b < 4) {
                    $e = 4;
                }
                else {
                    $e = 3;
                }
                $d = round($b / 4);
                $c = mb_substr($ans, 0, $d);
                for ($i = $d; $i < $b;++$i) {
                    $c = "$c*";
                }
                db_query("INSERT INTO `chat` VALUES(
'0', ?,'', 'm',?,'智多星','','', ?, '127.0.0.1', 'Nokia3310', '', '')", array ($id, $realtime, '提示：' . $c));
                db_query("update `chat` set otv=? where id=?", array ($e, $prov['id']));
            }

            if ($prov['otv'] == "3" && $prov['time'] < intval($realtime - 100))

                {
                $vopr = db_query("select * from `vik` where id=?", array ($prov['realid']));
                $vopr1 = $vopr->fetch();
                $ans = $vopr1['otvet'];
                $b = mb_strlen($ans);
                $d = (round($b / 3)) + 1;
                $c = mb_substr($ans, 0, $d);
                for ($i = $d; $i < $b;++$i) {
                    $c = "$c*";
                }
                db_query("INSERT INTO `chat` VALUES(
'0', ?,'', 'm',?,'智多星','','', ?, '127.0.0.1', 'Nokia3310', '', '')", array ($id, $realtime, '第二次提示：' . $c));
                db_query("update `chat` set otv='4' where id=?", array ($prov['id']));
            }

            if ($prov['otv'] == "5" && $prov['time'] < intval($realtime - 15))

                {
                $v = db_query("select * from `vik` ");
                $c = $v->rowCount();
                $num = rand(1, $c);
                $vik = db_query("select * from `vik` where id=?", array ($num));
                $vik1 = $vik->fetch();
                $vopros = $vik1['vopros'];
                $len = mb_strlen($vik1['otvet']);
                db_query("INSERT INTO `chat` VALUES(
'0', ?,?, 'm',?,'智多星','','vop', ?, '127.0.0.1', 'Nokia3310', '', '2')", array ($id, $num, $realtime, '<b>问题：' . $vopros . '（' . $len . ' 个字）</b>'));
            }

            if (!empty ($prov['time']) && $prov['time'] < ($realtime - 150))

                {
                if ($prov['otv'] == "1") {
                    $v = db_query("select * from `vik` ");
                    $c = $v->rowCount();
                    $num = rand(1, $c);
                    $vik = db_query("select * from `vik` where id=?", array ($num));
                    $vik1 = $vik->fetch();
                    $vopros = $vik1['vopros'];
                    $len = mb_strlen($vik1['otvet']);
                    db_query("INSERT INTO `chat` VALUES(
'0', ?,?, 'm',?,'智多星','','vop', ?, '127.0.0.1', 'Nokia3310', '', '2')", array ($id, $num, $realtime, '<b>问题：' . $vopros . '（' . $len . ' 个字）</b>'));
                }
                if ($prov['otv'] == "4") {
                    db_query("INSERT INTO `chat` VALUES(
'0', ?,'', 'm',?,'智多星','','', '时间到！没有人猜中！','127.0.0.1', 'Nokia3310', '', '1')", array ($id, $realtime));
                    db_query("update `chat` set otv='1' where id=?", array ($prov['id']));
                }
            }
        }
        $refr = rand(0, 999);
        $arefresh = true;
        require_once ('chat_header.php');
        if ($set_chat['carea']) {
            echo "<form action='index.php?act=say&amp;id=" . $id . "' method='post'><textarea cols='" . $set_chat['carea_w'] . "' rows='" . $set_chat['carea_h'] .
            "' title='输入消息内容' name='msg'></textarea><br/>";
            echo "<input type='submit' title='点击发送' name='submit' value='发言'/><br/></form>";
        }
        else {
            echo '[1] <a href="index.php?act=say&amp;id=' . $id . '" accesskey="1">发言</a><br />';
        }
        echo '[2] <a href="index.php?id=' . $id . '&amp;refr=' . $refr . '" accesskey="2">刷新</a><br/>';
        echo '<div class="title1">' . $type1['text'] . '</div>';
        $req = db_query("SELECT COUNT(*) FROM `chat` WHERE `refid` = ? AND `type` = 'm'", array ($id));
        $colmes = $req->fetchColumn();
        $req = db_query("SELECT * FROM `chat` WHERE `refid` = ? AND `type` = 'm' ORDER BY `time` DESC LIMIT " . $start . "," . $set_chat['chmes'], array ($id));
        $i = 0;
        $lr = 0;
        while ($mass = $req->fetch()) {
            $ign = db_query("SELECT COUNT(*) FROM `privat` WHERE `me` = ? AND `ignor` = ?", array ($login, $mass['from']));
            $ign1 = $ign->fetchColumn();
            $als = db_query("select * from `users` where name=?", array ($mass['from']));
            $als1 = $als->fetch();
            $psw = $als1['alls'] ?? null;
            if (($mass['dpar'] != 1 || $mass['to'] == $login || $mass['from'] == $login || $rights == 9) && ($ign1 == 0 || $rights == 2 || $rights >= 6)) {
                if ($type1['dpar'] != 'in' || $psw == $datauser['alls']) {
                    if ($mass['from'] != "智多星") {
                        $uz = db_query("select * from `users` where name=?", array ($mass['from']));
                        $mass1 = $uz->fetch();
                    }
                    echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                    if ($mass['from'] != "智多星") {
                        if ((!empty ($_SESSION['uid'])) && ($_SESSION['uid'] != $mass1['id'])) {
                            echo "<a href='index.php?act=say&amp;id=" . $mass['id'] . "'><b><font color=''>$mass[from]</font></b></a> ";
                        }
                        else {
                            echo "<b><font color=''>$mass[from]</font></b>";
                        }
                    }
                    else {
                        echo "<b><font color=''>$mass[from]</font></b>";
                    }
                    $vrp = $mass['time'] + $set_user['sdvig'] * 3600;
                    $vr = date("H:i", $vrp);
                    if ($mass['from'] != "智多星") {
                        switch ($mass1['rights']) {
                            case 7 :
                                echo " [管理] ";
                                break;
                            case 6 :
                                echo " [超版] ";
                                break;
                            case 2 :
                                echo " [聊天版主] ";
                                break;
                            case 1 :
                                echo " [执法] ";
                                break;
                        }
                    }
                    echo "($vr): ";
                    if (!empty ($mass['nas'])) {
                        echo "<font color=''>$mass[nas]</font><br/>";
                    }
                    if ($mass['dpar'] == 1) {
                        echo "<font color=''>[私]</font>";
                    }
                    if (!empty ($mass['to'])) {
                        if ($mass['to'] == $login) {
                            echo "<font color=''><b>";
                        }
                        echo "$mass[to], ";
                        if ($mass['to'] == $login) {
                            echo "</b></font>";
                        }
                    }
                    $text = tags($mass['text']);
                    if ($set_user['smileys'])
                        $text = smileys($text, ($mass['from'] != "智多星" && ($mass1['rights'] ?? null) >= 1) ? 1 : 0);
                    if ($mass['to'] == $login) {
                        echo '<b>';
                    }
                    echo $text . '<br/>';
                    if ($mass['to'] == $login) {
                        echo '</b>';
                    }
                    echo "</div>";
                    ++$lr;
                }
            }
            if (($mass['dpar'] != 1 || $mass['to'] == $login || $mass['from'] == $login || $rights == 9) && ($ign1 == 0 || $rights == 2 || $rights >= 6)) {
                if ($type1['dpar'] != "in" || $psw == $datauser['alls']) {
                    ++$i;
                }
            }
        }
        echo '<div class="title2"><a href="who.php?id=' . $id . '">谁在聊天室 (' . wch($id) . '/' . wch(0, 1) . ')</a></div>';
        if ($colmes > $set_chat['chmes']) {
            echo '<p>' . pagenav('?id=' . $id . '&amp;', $start, $colmes, $set_chat['chmes']) . '</p>';
            echo '<p><form action="index.php" method="get">
			<input type="hidden" name="id" value="' . $id . '"/>
			<input type="text" name="page" size="2"/>
			<input type="submit" value="跳到页 &gt;&gt;"/></form></p>';
        }
        echo '[0] <a href="index.php?" accesskey="0">大厅</a><br/>';
        if ($type1['dpar'] == "in") {
            echo '[3] <a href="index.php?act=chpas&amp;id=' . $id . '" accesskey="3">修改密码</a><br/>';
        }
        if ($rights == 2 || $rights >= 6) {
            echo '[5] <a href="index.php?act=room&amp;id=' . $id . '" accesskey="5">清空房间</a><br/>';
        }
        require_once ('chat_footer.php');
        break;

    default :
        require_once ("../incfiles/head.php");
        echo "错误！<br/>&#187;<a href='index.php?'>返回聊天室</a><br/>";
        require_once ('chat_footer.php');
}

?>