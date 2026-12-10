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

$textl = '聊天室';
$headmod = 'chat';
require_once ("../incfiles/core.php");

$error = '';
if (!$set['mod_chat'] && $rights < 7)
    $error = '聊天室已关闭';
elseif (!empty($ban['1']) || !empty($ban['12']))
    $error = '您已被禁止进入聊天室';
elseif (!$user_id)
    $error = '聊天室仅对<a href="../login.php">已登录</a>用户开放';
if ($error) {
    require_once ("../incfiles/head.php");
    echo '<div class="rmenu"><p>' . $error . '</p></div>';
    require_once ("../incfiles/end.php");
    exit;
}

$set_chat = empty($datauser['set_chat']) ? array() : (unserialize($datauser['set_chat']) ?: array());
if (empty ($set_chat)) {
    $set_chat['refresh'] = 20;
    $set_chat['chmes'] = 10;
    $set_chat['carea'] = 0;
    $set_chat['carea_w'] = 20;
    $set_chat['carea_h'] = 2;
    $set_chat['mood'] = '平静';
}

$where = 'chat';
if (!empty ($id)) {
    $place_row = db_query("SELECT `type`, `refid` FROM `chat` WHERE `id` = ? LIMIT 1", array ($id))->fetch();
    if ($place_row && $place_row['type'] === 'r') {
        $where = 'chat,' . $id;
    }
    elseif ($place_row && $place_row['type'] === 'm' && intval($place_row['refid']) > 0) {
        $where = 'chat,' . intval($place_row['refid']);
    }
}
$headmod = $where;
if ($user_id)
    db_query("UPDATE `users` SET `place` = ?, `lastdate` = ? WHERE `id` = ?", array ($where, $realtime, $user_id));

switch ($act) {
    case "room" :
        if (($rights == 2 || $rights >= 6) && $id) {
            $typ = db_query("SELECT * FROM `chat` WHERE `id` = ? LIMIT 1", array ($id));
            $ms = $typ->fetch();
            if (($ms['type'] ?? null) != "r") {
                require_once ("../incfiles/head.php");
                echo "错误！<br/><a href='index.php?'>返回聊天室</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            if (isset ($_GET['yes']) && csrf_check()) {
                db_query("DELETE FROM `chat` WHERE `refid` = ?", array ($id));
                header("Location: $home/chat/index.php?id=$id");
            }
            else {
                require_once ("../incfiles/head.php");
                echo '<p>确定要清空该房间吗？<br/><a href="index.php?act=room&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">是</a> | <a href="index.php?id=' . $id . '">否</a></p>';
            }
        }
        require_once ("../incfiles/end.php");
        break;

    case "moders" :
        require_once ("../incfiles/head.php");
        echo "<b>聊天室版主</b><br/>";
        $mod = db_query("select * from `users` where rights='2'");
        $mod2 = $mod->rowCount();
        if ($mod2 != 0) {
            while ($mod1 = $mod->fetch()) {
                if ($login != $mod1['name']) {
                    echo "<a href='../str/anketa.php?id=" . $mod1['id'] . "'><font color=''>$mod1[name]</font></a>";
                }
                else {
                    echo "<font color=''>$mod1[name]</font>";
                }
                $ontime = $mod1['lastdate'];
                $ontime2 = $ontime + 300;
                if ($realtime > $ontime2) {
                    echo '<font color="#FF0000"> [离线]</font>';
                }
                else {
                    echo '<font color="#00AA00"> [在线]</font>';
                }
            }
        }
        else {
            echo "暂未指定<br/>";
        }
        echo "<a href='index.php?id=" . $id . "'>返回</a><br/>";
        require_once ("../incfiles/end.php");
        break;

    case "say" :
        if (empty ($id)) {
            require_once ("../incfiles/head.php");
            echo "错误！<br/><a href='?'>返回聊天室</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
        }

        $old = ($rights) ? 5 : 10;
        if ($datauser['lastpost'] > ($realtime - $old)) {
            require_once ("../incfiles/head.php");
            echo '<p><b>防刷屏限制！</b><br />您发言过于频繁<br/>间隔需满 ' . $old . ' 秒<br/><br/><a href="index.php?id=' . $id . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        $type = db_query("SELECT * FROM `chat` WHERE `id` = ? LIMIT 1", array ($id));
        $type1 = $type->fetch();
        $tip = $type1['type'] ?? '';
        switch ($tip) {
            case "r" :
                if (isset ($_POST['submit'])) {
                    if (empty ($_POST['msg'])) {
                        require_once ("../incfiles/head.php");
                        echo "您还没有输入消息内容！<br/><a href='index.php?act=say&amp;id=" . $id . "'>重试</a><br/>";
                        require_once ("../incfiles/end.php");
                        exit;
                    }
                    $msg = check(trim($_POST['msg']));
                    $msg = mb_substr($msg, 0, 500);
                    $agn = strtok($agn, ' ');
                    db_query("insert into `chat` values(0,?,'','m',?,?,'','0',?,?,?,'','')", array ($id, $realtime, $login, $msg, $ipp, $agn));
                    if (empty ($datauser['postchat'])) {
                        $fpst = 1;
                    }
                    else {
                        $fpst = $datauser['postchat'] + 1;
                    }
                    db_query("UPDATE `users` SET
						`postchat` = ?,
						`lastpost` = ?
						WHERE `id` = ?", array ($fpst, $realtime, $user_id));
                    if ($type1['dpar'] == "vik") {
                        $protv = db_query("select * from `chat` where dpar='vop' and type='m' order by time desc");
                        $prr = array();
                        while ($protv2 = $protv->fetch()) {
                            $prr[] = $protv2['id'];
                        }
                        if (!empty($prr)) {
                            $pro = db_query("select * from `chat` where dpar='vop' and type='m' and id=?", array ($prr[0]));
                            $protv1 = $pro->fetch();
                        }
                        else {
                            $protv1 = false;
                        }
                        $prr = array();
                        $ans = $protv1['realid'] ?? null;
                        $vopr = db_query("select * from `vik` where id=?", array ($ans));
                        $vopr1 = $vopr->fetch();
                        $answer = $vopr1['otvet'] ?? null;
                        if (!empty ($msg) && !empty ($answer) && $protv1['otv'] != 1) {
                            if (mb_stripos($msg, $answer) !== false) {
                                $itg = $datauser['otvetov'] + 1;
                                switch (mb_strlen($answer) < 4 ? min($protv1['otv'], 3) : $protv1['otv']) {
                                    case "2" :
                                        $pods = "未使用提示";
                                        $bls = 5;
                                        break;
                                    case "3" :
                                        $pods = "使用了一次提示";
                                        $bls = 3;
                                        break;
                                    case "4" :
                                        $pods = "使用了两次提示";
                                        $bls = 2;
                                        break;
                                }
                                $balans = $datauser['balans'] + $bls;
                                $otvtime = $realtime - $protv1['time'];
                                if ($datauser['sex'] == "m") {
                                    $tx =
                                    "太棒了！你用时 {$otvtime} 秒（{$pods}）答对了正确答案：{$answer}，获得 {$bls} 积分。累计答对：<b>{$itg}</b> 题，当前游戏积分：{$balans} 分。";
                                }
                                else {
                                    $tx =
                                    "太棒了！你用时 {$otvtime} 秒（{$pods}）答对了正确答案：{$answer}，获得 {$bls} 积分。累计答对：<b>{$itg}</b> 题，当前游戏积分：{$balans} 分。";
                                }
                                $mtim = $realtime + 1;
                                db_query("INSERT INTO `chat` VALUES(
'0',?,'','m',?,'智多星',?,'', ?, '127.0.0.1', 'Nokia3310', '','')", array ($id, $mtim, $login, $tx));
                                db_query("update `chat` set otv='1' where id=?", array ($protv1['id']));
                                db_query("update `users` set otvetov=?,balans=? where id=?", array ($itg, $balans, intval($_SESSION['uid'])));
                            }
                        }
                    }
                    header("location: $home/chat/index.php?id=$id");
                }
                else {
                    require_once ("chat_header.php");
                    echo '发送消息<br />（最多 500 字）';
                    echo '<div class="title1">' . $type1['text'] . '</div>';
                    echo "<form action='index.php?act=say&amp;id=" . $id . "' method='post'><textarea cols='" . $set_chat['carea_w'] . "' rows='" . $set_chat['carea_h'] .
                    "' title='输入消息内容' name='msg'></textarea><br/>";
                    echo "<input type='submit' title='点击发送' name='submit' value='发送'/></form>";
                    echo "<div class='title2'><a href='../str/smile.php'>表情</a><br/>";
                    echo "</div><br />[0] <a href='index.php?id=" . $id . "' accesskey='0'>返回</a>";
                }
                break;

            case "m" :
                $th = $type1['refid'];
                $th2 = db_query("select * from `chat` where id= ?", array ($th));
                $th1 = $th2->fetch();
                if (isset ($_POST['submit'])) {
                    $flt = $realtime - 10;
                    $af = db_query("select * from `chat` where type='m' and time>? and `from`= ?", array ($flt, $login));
                    $af1 = $af->rowCount();
                    if ($af1 != 0) {
                        require_once ("../incfiles/head.php");
                        echo "防刷屏限制！您发言过于频繁<br/>间隔需满 10 秒<br/><a href='index.php?id=" . $th . "'>返回</a><br/>";
                        require_once ("../incfiles/end.php");
                        exit;
                    }
                    if (empty ($_POST['msg'])) {
                        require_once ("../incfiles/head.php");
                        echo "您还没有输入消息内容！<br/><a href='index.php?act=say&amp;id=" . $id . "'>重试</a><br/>";
                        require_once ("../incfiles/end.php");
                        exit;
                    }
                    $to = $type1['from'];
                    $priv = intval($_POST['priv'] ?? 0);
                    $nas = check($_POST['nas'] ?? '');
                    $msg = check(trim($_POST['msg']));
                    $msg = mb_substr($msg, 0, 500);
                    db_query("insert into `chat` values(0,?,'','m',?,?,?,?,?,?,?,?,'')", array ($th, $realtime, $login, $to, $priv, $msg, $ipp, $agn, $nas));
                    if (empty ($datauser['postchat'])) {
                        $fpst = 1;
                    }
                    else {
                        $fpst = $datauser['postchat'] + 1;
                    }
                    db_query("update `users` set  postchat=? where id=?", array ($fpst, intval($_SESSION['uid'])));
                    if (($th1['dpar'] ?? null) == "vik") {
                        $protv = db_query("select * from `chat` where dpar='vop' and type='m' order by time desc");
                        $prr = array();
                        while ($protv2 = $protv->fetch()) {
                            $prr[] = $protv2['id'];
                        }
                        if (!empty($prr)) {
                            $pro = db_query("select * from `chat` where dpar='vop' and type='m' and id=?", array ($prr[0]));
                            $protv1 = $pro->fetch();
                        }
                        else {
                            $protv1 = false;
                        }
                        $prr = array();
                        $ans = $protv1['realid'] ?? null;
                        $vopr = db_query("select * from `vik` where id=?", array ($ans));
                        $vopr1 = $vopr->fetch();
                        $answer = $vopr1['otvet'] ?? null;
                        if (!empty ($msg) && !empty ($answer) && $protv1['otv'] != 1) {
                            if (mb_stripos($msg, $answer) !== false) {
                                $itg = $datauser['otvetov'] + 1;
                                switch (mb_strlen($answer) < 4 ? min($protv1['otv'], 3) : $protv1['otv']) {
                                    case "2" :
                                        $pods = "未使用提示";
                                        $bls = 5;
                                        break;
                                    case "3" :
                                        $pods = "使用了一次提示";
                                        $bls = 3;
                                        break;
                                    case "4" :
                                        $pods = "使用了两次提示";
                                        $bls = 2;
                                        break;
                                }
                                $balans = $datauser['balans'] + $bls;
                                $otvtime = $realtime - $protv1['time'];
                                if ($datauser['sex'] == "m") {
                                    $tx =
                                    "太棒了！你用时 {$otvtime} 秒（{$pods}）答对了正确答案：{$answer}，获得 {$bls} 积分。累计答对：<b>{$itg}</b> 题，当前游戏积分：{$balans} 分。";
                                }
                                else {
                                    $tx =
                                    "太棒了！你用时 {$otvtime} 秒（{$pods}）答对了正确答案：{$answer}，获得 {$bls} 积分。累计答对：<b>{$itg}</b> 题，当前游戏积分：{$balans} 分。";
                                }
                                $mtim = $realtime + 1;
                                db_query("INSERT INTO `chat` VALUES(
'0',?,'','m',?,'智多星',?,'', ?, '127.0.0.1', 'Nokia3310', '','')", array ($th, $mtim, $login, $tx));
                                db_query("update `chat` set otv='1' where id=?", array ($protv1['id']));
                                db_query("update `users` set otvetov=?,balans=? where id=?", array ($itg, $balans, intval($_SESSION['uid'])));
                            }
                        }
                    }
                    header("location: $home/chat/index.php?id=$th");
                }
                else {
                    require_once ("chat_header.php");
                    $user = db_query("select * from `users` where name=?", array ($type1['from']));
                    $ruz = $user->rowCount();
                    if ($ruz != 0) {
                        $udat = $user->fetch();
                        echo "<a href='../str/anketa.php?id=" . $udat['id'] . "'><b>$type1[from]</b></a>";
                        echo " (id: $udat[id])";
                        $ontime = $udat['lastdate'];
                        $ontime2 = $ontime + 300;
                        if ($realtime > $ontime2) {
                            echo "<font color=''> [离线]</font><br/>";
                        }
                        else {
                            echo "<font color=''> [在线]</font><br/>";
                        }
                        if ($udat['dayb'] == $day && $udat['monthb'] == $mon) {
                            echo "<font color=''>今日寿星！！！</font><br/>";
                        }
                        switch ($udat['rights']) {
                            case 7 :
                                echo ' 管理员 ';
                                break;
                            case 6 :
                                echo ' 超级版主 ';
                                break;
                            case 5 :
                                echo ' 文库版主 ';
                                break;
                            case 4 :
                                echo ' 下载区版主 ';
                                break;
                            case 3 :
                                echo ' 论坛版主 ';
                                break;
                            case 2 :
                                echo ' 聊天室版主 ';
                                break;
                            case 1 :
                                echo ' 执法员 ';
                                break;
                            default :
                                echo ' 用户 ';
                                break;
                        }
                        echo '<br/>';
                        if (!empty ($udat['status'])) {
                            echo $udat['status'] . '<br/>';
                        }
                        if ($udat['sex'] == "m") {
                            echo "男生<br/>";
                        }
                        if ($udat['sex'] == "zh") {
                            echo "女生<br/>";
                        }
                        if (!empty ($udat['balans'])) {
                            echo "游戏积分：$udat[balans] 分<br/>";
                        }
                        if ((($udat['ban'] ?? null) == "1" && ($udat['bantime'] ?? 0) > $realtime) || ($udat['ban'] ?? null) == "2") {
                            echo "<font color=''>已封禁！</font><br/>";
                        }
                        if (empty ($udat['nastroy'])) {
                            $nstr = "无心情";
                        }
                        else {
                            $nstr = $udat['nastroy'];
                        }
                        echo "心情：$nstr<br/>";
                    }
                    echo "在房间 <b>" . ($th1['text'] ?? '') . "</b> 中发言<br />回复 <b>$type1[from]</b>（最多 500 字）：<br/><form action='index.php?act=say&amp;id=" . $id . "' method='post'>";
                    echo "<textarea cols='40' rows='3' title='输入回复内容' name='msg'></textarea><br/>";
                    echo '<select name="priv">';
                    echo '<option value="0">公开</option>';
                    echo '<option value="1">悄悄话</option>';
                    echo '</select><br/>';
                    echo
                    "语气：<br/><select name='nas'>
<option value=''>无语气</option>
<option value='[开心地] '>开心地</option>
<option value='[难过地] '>难过地</option>
<option value='[惊讶地] '>惊讶地</option>
<option value='[温柔地] '>温柔地</option>
<option value='[害羞地] '>害羞地</option>
<option value='[撒娇地] '>撒娇地</option>
<option value='[委屈地] '>委屈地</option>
<option value='[坚持地] '>坚持地</option>
<option value='[小声地] '>小声地</option>
<option value='[凶狠地] '>凶狠地</option>
<option value='[震惊地] '>震惊地</option>
<option value='[沮丧地] '>沮丧地</option>
<option value='[嘲讽地] '>嘲讽地</option>
<option value='[笑趴了] '>笑趴了</option>
<option value='[厚脸皮地] '>厚脸皮地</option>
<option value='[害怕地] '>害怕地</option>
<option value='[恶狠狠地] '>恶狠狠地</option>
<option value='[微笑着] '>微笑着</option>
<option value='[眨着眼] '>眨着眼</option>
<option value='[郁闷地] '>郁闷地</option>
<option value='[疲惫地] '>疲惫地</option>
<option value='[若有所思地] '>若有所思地</option>
<option value='[坦白地] '>坦白地</option>
</select><br/>";
                    echo "<input type='submit' title='点击发送' name='submit' value='发送'/><br/></form>";
                    echo "<a href='../str/smile.php'>表情</a><br/>";
                    if ($ruz != 0) {
                        echo "<br/><a href='../str/pradd.php?act=write&amp;adr=" . $udat['id'] . "'>发送私信</a><br/>";
                        if (($rights == 2 || $rights >= 6)) {
                            echo "<a href='../str/users_ban.php?act=ban&amp;id=" . $udat['id'] . "'>踢出</a><br/>";
                        }
                    }
                    echo "<a href='index.php?id=" . $type1['refid'] . "'>返回</a><br/>";
                }
                break;

            default :
                require_once ("../incfiles/head.php");
                echo "错误！<br/>&#187;<a href='?'>返回聊天室</a><br/>";
                break;
        }
        require_once ('chat_footer.php');
        break;

    case "chpas" :
        $_SESSION['intim'] = "";
        header("location: $home/chat/index.php?id=$id");
        break;

    case "pass" :
        if (isset($_POST['parol']) && $user_id) {
            $parol = check($_POST['parol']);
            $_SESSION['intim'] = $parol;
            db_query("update `users` set alls=? where id=?", array ($parol, $user_id));
        }
        header("location: $home/chat/index.php?id=$id");
        break;

    default :
        if ($id) {
            require_once ('room.php');
        }
        else {
            require_once ('hall.php');
        }
}

?>