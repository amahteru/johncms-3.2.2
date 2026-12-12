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

$textl = '私信';
require_once ("../incfiles/core.php");

function pm_delete($rows) {
    $files = array ();
    foreach ($rows as $row) {
        db_query("DELETE FROM `privat` WHERE `id` = ? LIMIT 1", array ($row['id']));
        if (!empty ($row['attach']))
            $files[$row['attach']] = 1;
    }
    foreach (array_keys($files) as $file) {
        if (!db_query("SELECT COUNT(*) FROM `privat` WHERE `attach` = ?", array ($file))->fetchColumn() && is_file('../pratt/' . basename($file)))
            unlink('../pratt/' . basename($file));
    }
}

if ($user_id) {
    $msg = check(mb_substr(trim($_POST['msg'] ?? ''), 0, 5000));
    $foruser = check(trim($_POST['foruser'] ?? ''));
    $tem = check(mb_substr(trim($_POST['tem'] ?? ''), 0, 100));
    $idm = intval($_POST['idm'] ?? 0);
    $act = isset ($_GET['act']) ? $_GET['act'] : '';
    switch ($act) {
        case 'send' :

            $old = ($rights > 0) ? 10 : 30;
            if ($datauser['lastpost'] > ($realtime - $old)) {
                require_once ("../incfiles/head.php");
                echo "<p><b>防灌水限制！</b><br />发送过于频繁<br/>请等待 $old 秒<br/><br/><a href='../index.php?act=cab'>返回</a></p>";
                require_once ("../incfiles/end.php");
                exit;
            }
            require_once ("../incfiles/head.php");
            if (!empty($ban['1']) || !empty($ban['3'])) {
                echo display_error('您已被禁止发送私信', '<a href="../index.php?act=cab">返回</a>');
                require_once ("../incfiles/end.php");
                exit;
            }
            $ign = db_query("select * from `privat` where me=? and ignor=?", array ($foruser, $login));
            $ign1 = $ign->rowCount();
            if ($ign1 != 0) {
                echo "您无法向 $foruser 发送私信，因为您在对方的黑名单中！<br/><a href='../index.php?act=cab'>返回私信</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            if (!empty ($foruser) and !empty ($msg)) {
                $m = db_query("select * from `users` where name=?", array ($foruser));
                $count = $m->rowCount();
                if ($count == 1) {
                    $messag = db_query("select * from `users` where name=?", array ($foruser));
                    $us = $messag->fetch();
                    $adres = $us['id'];
                    $do_file = false;
                    $do_file_mini = false;
                    $fname = '';
                    if (isset($_FILES['fail']['size']) && $_FILES['fail']['size'] > 0) {
                        $do_file = true;
                        $fname = strtolower($_FILES['fail']['name'] ?? '');
                        $fsize = $_FILES['fail']['size'];
                    }
                    elseif (isset($_POST['fail1']) && strlen($_POST['fail1']) > 0) {
                        $do_file_mini = true;
                        $array = explode('file=', $_POST['fail1']);
                        $fname = strtolower($array [0]);
                        $filebase64 = $array [1] ?? '';
                        $fsize = strlen(base64_decode($filebase64));
                    }
                    if ($do_file || $do_file_mini) {
                        $al_ext = array('rar', 'zip', 'pdf', 'txt', 'tar', 'gz', 'jpg', 'jpeg', 'gif', 'png', 'bmp', '3gp', 'mp3', 'mpg', 'sis', 'thm', 'jar', 'jad', 'cab', 'sis', 'sisx', 'exe', 'msi');
                        $ext = explode(".", $fname);
                        if ($fsize >= 1024 * $flsz) {
                            echo '<p><b>错误！</b></p><p>文件大小超过 ' . $flsz . ' KB。';

                            echo '</p><p><a href="pradd.php?act=write&amp;adr=' . $adres . '">重试</a></p>';
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        if (count($ext) != 2) {
                            echo '<p><b>错误！</b></p><p>文件名格式不正确！<br />';
                            echo '仅允许发送包含文件名和单一扩展名的文件（<b>name.ext</b>）。<br />';
                            echo '禁止发送无文件名、无扩展名或包含双扩展名的文件。';
                            echo '</p><p><a href="pradd.php?act=write&amp;adr=' . $adres . '">重试</a></p>';
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        if (!in_array($ext[1], $al_ext)) {
                            echo '<p><b>错误！</b></p><p>不支持的文件类型！<br />';
                            echo '仅允许发送以下扩展名的文件：<br />';
                            echo implode(', ', $al_ext);
                            echo '</p><p><a href="pradd.php?act=write&amp;adr=' . $adres . '">重试</a></p>';
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        if (mb_strlen($fname) > 30) {
                            echo '<p><b>错误！</b></p><p>文件名长度不得超过 30 个字符！';
                            echo '</p><p><a href="pradd.php?act=write&amp;adr=' . $adres . '">重试</a></p>';
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        if (!file_name_ok($fname)) {
                            echo '<p><b>错误！</b></p><p>文件名“<b>' . htmlspecialchars($fname, ENT_QUOTES, 'UTF-8') . '</b>”包含不允许的字符。<br />';
                            echo '仅允许使用中英文字母、数字、空格及部分符号 ( .()+_- )<br />禁止包含空格。';
                            echo '</p><p><a href="pradd.php?act=write&amp;adr=' . $adres . '">重试</a></p>';
                            require_once ('../incfiles/end.php');
                            exit;
                        }
                        if (file_exists("../pratt/$fname")) {
                            $fname = $realtime . $fname;
                        }
                        if ($do_file) {
                            if ((move_uploaded_file($_FILES["fail"]["tmp_name"], "../pratt/$fname")) == true) {
                                @ chmod("../pratt/$fname", 0777);
                                echo '附件上传成功！<br/>';
                            }
                            else {
                                echo '附件上传失败。<br/><a href="pradd.php?act=write&amp;adr=' . $adres . '">重试</a><br/>';
                                require_once ('../incfiles/end.php');
                                exit;
                            }
                        }
                        elseif ($do_file_mini) {
                            if (strlen($filebase64) > 0) {
                                $FileName = "../pratt/$fname";
                                $filedata = base64_decode($filebase64);
                                $fid = @ fopen($FileName, "wb");
                                if ($fid) {
                                    if (flock($fid, LOCK_EX)) {
                                        fwrite($fid, $filedata);
                                        flock($fid, LOCK_UN);
                                    }
                                    fclose($fid);
                                }
                                if (file_exists($FileName) && filesize($FileName) == strlen($filedata)) {
                                    echo '附件上传成功。<br/>';
                                }
                                else {
                                    echo '附件上传失败。<br/><a href="pradd.php?act=write&amp;adr=' . $adres . '">重试</a><br/>';
                                    require_once ('../incfiles/end.php');
                                    exit;
                                }
                            }
                        }
                    }
                    db_query("insert into `privat` values(0,?,?,?,?,'in','no',?,'0','','','',?)", array ($foruser, $msg, $realtime, $login, $tem, $fname));
                    db_query("insert into `privat` values(0,?,?,?,?,'out','no',?,'0','','','',?)", array ($foruser, $msg, $realtime, $login, $tem, $fname));
                    if (!empty ($idm)) {
                        db_query("update `privat` set otvet='1' where id=? and user=?", array ($idm, $login));
                    }
                    db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
                    echo "<p>私信已发送！</p>";
                    if (!empty ($_SESSION['refpr'])) {
                        echo "<a href='" . $_SESSION['refpr'] . "'>返回上一页</a><br/>";
                    }
                    $_SESSION['refpr'] = "";
                }
                else {
                    echo "该用户不存在<br/>";
                }
            }
            else {
                echo "请输入收件人用户名和私信内容！<br/>";
            }
            break;

        case 'load' :
            $id = intval($_GET['id'] ?? 0);
            $fil = db_query("select * from `privat` where id=? and (user=? or author=?)", array ($id, $login, $login));
            $mas = $fil->fetch();
            if (!$mas) {
                require_once ("../incfiles/head.php");
                echo "错误！<br/>&#187;<a href='pradd.php?act=in'>返回私信</a><br/>";
                require_once ("../incfiles/end.php");
                exit;
            }
            $att = $mas['attach'];
            if (!empty ($att)) {
                $tfl = strtolower(format(trim($att)));
                $df = array("asp", "aspx", "shtml", "htd", "php", "php3", "php4", "php5", "phtml", "htt", "cfm", "tpl", "dtd", "hta", "pl", "js", "jsp");
                if (in_array($tfl, $df)) {
                    require_once ("../incfiles/head.php");
                    echo "错误！<br/>&#187;<a href='pradd.php'>返回私信</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                $att_path = '../pratt/' . basename($att);
                if (is_file($att_path)) {
                    while (ob_get_level())
                        ob_end_clean();
                    header('Content-Type: application/octet-stream');
                    header('X-Content-Type-Options: nosniff');
                    header("Content-Disposition: attachment; filename*=UTF-8''" . rawurlencode(basename($att)));
                    header('Content-Length: ' . filesize($att_path));
                    readfile($att_path);
                    exit;
                }
            }
            require_once ("../incfiles/head.php");
            echo "错误！<br/>&#187;<a href='pradd.php?act=in'>返回私信</a><br/>";
            require_once ("../incfiles/end.php");
            exit;
            break;

        case 'write' :
            require_once ("../incfiles/head.php");
            if (!empty($ban['1']) || !empty($ban['3'])) {
                echo display_error('您已被禁止发送私信', '<a href="../index.php?act=cab">返回</a>');
                require_once ("../incfiles/end.php");
                exit;
            }
            $old = ($rights > 0) ? 10 : 30;
            if ($datauser['lastpost'] > ($realtime - $old)) {
                require_once ("../incfiles/head.php");
                echo "<p><b>防灌水限制！</b><br />发送过于频繁<br/>请等待 $old 秒<br/><br/><a href='../index.php?act=cab'>返回</a></p>";
                require_once ("../incfiles/end.php");
                exit;
            }
            require_once ("../incfiles/head.php");
            if (!empty ($_GET['adr'])) {
                $messages = db_query("select * from `users` where id=?", array (intval($_GET['adr'])));
                $user = $messages->fetch();
                $adresat = $user['name'] ?? null;
                $tema = "你好，{$adresat}！";
                $ign = db_query("select * from `privat` where me=? and ignor=?", array ($adresat, $login));
                $ign1 = $ign->rowCount();
                if ($ign1 != 0) {
                    echo "您无法向 $adresat 发送私信，因为您在对方的黑名单中！<br/><a href='../index.php?act=cab'>返回私信</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
            }
            else {
                $tema = "你好！";
            }
            if (!empty ($_GET['id'])) {
                $id = intval($_GET['id']);
                $messages2 = db_query("select * from `privat` where id=? and (user=? or author=?)", array ($id, $login, $login));
                $tm = $messages2->fetch();
                if (!$tm) {
                    echo "错误！<br/><a href='pradd.php?act=in'>返回私信</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                $thm = $tm['temka'];
                if (stristr($thm, "Re:")) {
                    $thm = str_replace("Re:", "", $thm);
                    $tema = "Re[1]: $thm";
                }
                elseif (stristr($thm, "Re[")) {
                    $t1 = str_replace("Re[", "", $thm);
                    $t1 = strtok($t1, "]");
                    $t1 = intval($t1) + 1;
                    $o = explode(" ", $thm);
                    $thm = str_replace("$o[0]", "", $thm);
                    $tema = "Re[$t1]:$thm";
                }
                else {
                    $tema = "Re: $thm";
                }
            }
            if (isset ($_GET['bir'])) {
                $tema = "生日快乐！！！";
            }
            echo "发送私信<br/>";
            echo "<form action='pradd.php?act=send' method='post' enctype='multipart/form-data'>收件人：";
            if (!empty ($_GET['adr'])) {
                echo " $adresat<br/>";
                echo "<input type='hidden' name='foruser' value='" . $adresat . "'/>";
            }
            else {
                echo "<br/><input type='text' name='foruser'/>";
            }
            echo " <br/>主题：<br/><input type='text' name='tem' value='" . $tema .
            "'/><br/> 消息内容：<br/><textarea rows='5' name='msg'></textarea><br/>添加附件（最大 $flsz KB）：<br/><input type='file' name='fail'/><hr/>添加附件（Opera Mini）：<br/><input name='fail1' value =''/>&nbsp;<br/>
<a href='op:fileselect'>选择文件</a><hr/>";
            echo "<input type='hidden' name='idm' value='" . $id . "'/><input type='submit' value='发送' /></form>";
            echo "<a href='smile.php'>表情</a><br/>";
            break;

        case 'delch' :
            require_once ("../incfiles/head.php");
            if (isset ($_GET['yes']) && csrf_check() && !empty ($_SESSION['pm_dc'])) {
                $dc = $_SESSION['pm_dc'];
                $prd = !empty ($_SESSION['pm_prd']) ? $_SESSION['pm_prd'] : 'pradd.php?act=in';
                unset($_SESSION['pm_dc'], $_SESSION['pm_prd']);
                $rows = array();
                foreach ($dc as $delid) {
                    $row = db_query("SELECT * FROM `privat` WHERE `id` = ? AND ((`type` = 'in' AND `user` = ?) OR (`type` = 'out' AND `author` = ?)) LIMIT 1", array ($delid, $login, $login))->fetch();
                    if ($row)
                        $rows[] = $row;
                }
                pm_delete($rows);
                echo "已删除选中的私信<br/><a href='" . htmlspecialchars($prd, ENT_QUOTES, 'UTF-8') . "'>返回</a><br/>";
            }
            else {
                if (empty ($_POST['delch']) || !is_array($_POST['delch'])) {
                    echo "您尚未选择要删除的私信<br/><a href='pradd.php?act=in'>返回</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                $_SESSION['pm_dc'] = array_map('intval', $_POST['delch']);
                $_SESSION['pm_prd'] = getenv("HTTP_REFERER");
                echo "确定要删除选中的私信吗？<br/><a href='pradd.php?act=delch&amp;yes&amp;token=" . csrf_token() . "'>是</a> | <a href='" . htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8') . "'>否</a><br/>";
            }
            break;

        case 'in' :
            $headmod = 'pradd';
            require_once ("../incfiles/head.php");
            if (isset ($_GET['new'])) {
                $_SESSION['refpr'] = htmlspecialchars(getenv("HTTP_REFERER"), ENT_QUOTES, 'UTF-8');
                $total = db_query("SELECT COUNT(*) FROM `privat` WHERE `user` = ? AND `type` = 'in' AND `chit` = 'no'", array ($login))->fetchColumn();
                $req = db_query("SELECT * FROM `privat` WHERE `user` = ? AND `type` = 'in' AND `chit` = 'no' ORDER BY `id` DESC LIMIT " . $start . "," . $kmess, array ($login));
                echo '<div class="phdr">未读私信</div>';
            }
            else {
                $total = db_query("SELECT COUNT(*) FROM `privat` WHERE `user` = ? AND `type` = 'in'", array ($login))->fetchColumn();
                $req = db_query("SELECT * FROM `privat` WHERE `user` = ? AND `type` = 'in' ORDER BY `id` DESC LIMIT " . $start . "," . $kmess, array ($login));
                echo '<div class="phdr"><b>收件箱</b></div>';
            }
            echo '<form action="pradd.php?act=delch" method="post">';
            $i = 0;
            while ($res = $req->fetch()) {
                if ($res['chit'] == "no") {
                    echo '<div class="gmenu">';
                }
                else {
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                }
                echo '<input type="checkbox" name="delch[]" value="' . $res['id'] . '"/><a href="pradd.php?id=' . $res['id'] . '&amp;act=readmess">发件人：' . $res['author'] . '</a>';
                $vrp = $res['time'] + $set_user['sdvig'] * 3600;
                echo '&nbsp;<span class="gray">(' . date("Y-m-d H:i", $vrp) . ')<br/>主题：</span> ' . $res['temka'] . '<br/>';
                if (!empty ($res['attach'])) {
                    echo "+ 附件<br/>";
                }
                if ($res['otvet'] == 0) {
                    echo "未回复<br/>";
                }
                echo '</div>';
                ++$i;
            }
            if ($total > 0) {
                echo '<div class="rmenu"><input type="submit" value="删除所选"/></div>';
            }
            echo '</form>';
            echo '<div class="phdr">总计：' . $total . '</div>';
            if ($total > $kmess) {
                $new_q = isset($_GET['new']) ? '&amp;new' : '';
                echo '<p>' . pagenav('pradd.php?act=in' . $new_q . '&amp;', $start, $total, $kmess) . '</p>';
                echo '<p><form action="pradd.php?act=in' . $new_q . '" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
            }
            if ($total > 0) {
                echo "<a href='pradd.php?act=delread&amp;token=" . csrf_token() . "'>删除已读私信</a><br/>";
                echo "<a href='pradd.php?act=delin&amp;token=" . csrf_token() . "'>清空收件箱</a><br/>";
            }
            break;

        case 'delread' :
            require_once ("../incfiles/head.php");
            if (!csrf_check()) {
                echo "错误！<br/><a href='pradd.php?act=in'>返回私信</a><br/>";
                break;
            }
            pm_delete(db_query("select * from `privat` where user=? and type='in' and chit='yes'", array ($login))->fetchAll());
            echo "已删除所有已读私信<br/>";
            break;

        case 'delin' :
            require_once ("../incfiles/head.php");
            if (!csrf_check()) {
                echo "错误！<br/><a href='pradd.php?act=in'>返回私信</a><br/>";
                break;
            }
            pm_delete(db_query("select * from `privat` where user=? and type='in'", array ($login))->fetchAll());
            echo "收件箱已清空<br/>";
            break;

        case 'readmess' :
            require_once ("../incfiles/head.php");
            $id = intval($_GET['id'] ?? 0);
            $messages1 = db_query("select * from `privat` where user=? and type='in' and id=?", array ($login, $id));
            $massiv1 = $messages1->fetch();
            if (!$massiv1) {
                echo "错误！<br/><a href='pradd.php?act=in'>返回私信</a><br/>";
                break;
            }
            if ($massiv1['chit'] == "no") {
                db_query("update `privat` set `chit`='yes' where `id`=?", array ($massiv1['id']));
            }
            $newl = db_query("select * from `privat` where user = ? and type = 'in' and chit = 'no'", array ($login));
            $countnew = $newl->rowCount();
            if ($countnew > 0) {
                echo "<div style='text-align: center'><a href='$home/str/pradd.php?act=in&amp;new'><b><font color='red'>您有 $countnew 封未读私信</font></b></a></div>";
            }
            $mass = db_query("select * from `users` where `name`=?", array ($massiv1['author']))->fetch();
            $text = $massiv1['text'];
            $text = tags($text);
            if ($set_user['smileys'])
                $text = smileys($text, ($mass['rights'] ?? null) >= 1 ? 1 : 0);
            echo "<p>发件人：" . ($mass ? "<a href='anketa.php?id=" . $mass['id'] . "'>$massiv1[author]</a>" : $massiv1['author']) . "<br/>";
            $vrp = $massiv1['time'] + $set_user['sdvig'] * 3600;
            echo "(" . date("Y-m-d H:i", $vrp) . ")</p><p><div class='b'>主题：$massiv1[temka]<br/></div>内容：$text</p>";
            if (!empty ($massiv1['attach'])) {
                echo "<p>附件：<a href='?act=load&amp;id=" . $id . "'>$massiv1[attach]</a></p>";
            }
            echo "<hr /><p>" . ($mass ? "<a href='pradd.php?act=write&amp;adr=" . $mass['id'] . "&amp;id=" . $massiv1['id'] . "'>回复</a><br/>" : '') . "<a href='pradd.php?act=delmess&amp;del=" . $massiv1['id'] . "&amp;token=" . csrf_token() . "'>删除</a></p>";
            $mas2 = db_query("select * from `privat` where `time`=? and author=? and type='out'", array ($massiv1['time'], $massiv1['author']))->fetch();
            if ($mas2 && $mas2['chit'] == "no") {
                db_query("update `privat` set `chit`='yes' where `id`=?", array ($mas2['id']));
            }
            if ($massiv1['chit'] == "no") {
                db_query("update `privat` set `chit`='yes' where `id`=?", array ($massiv1['id']));
            }
            break;

        case 'delmess' :
            require_once ('../incfiles/head.php');
            if (!csrf_check()) {
                echo "错误！<br/><a href='pradd.php?act=in'>返回私信</a><br/>";
                break;
            }
            pm_delete(db_query("SELECT * FROM `privat` WHERE `id` = ? AND ((`type` = 'in' AND `user` = ?) OR (`type` = 'out' AND `author` = ?)) LIMIT 1", array (intval($_GET['del'] ?? 0), $login, $login))->fetchAll());
            echo '私信已删除！<br/>';
            break;

        case 'delout' :
            require_once ("../incfiles/head.php");
            if (!csrf_check()) {
                echo "错误！<br/><a href='pradd.php?act=in'>返回私信</a><br/>";
                break;
            }
            pm_delete(db_query("select * from `privat` where author=? and type='out'", array ($login))->fetchAll());
            echo "发件箱已清空<br/>";
            break;

        case 'out' :
            require_once ("../incfiles/head.php");
            $total = db_query("SELECT COUNT(*) FROM `privat` WHERE `author` = ? AND `type` = 'out'", array ($login))->fetchColumn();
            $req = db_query("SELECT * FROM `privat` WHERE `author` = ? AND `type` = 'out' ORDER BY `id` DESC LIMIT " . $start . "," . $kmess, array ($login));
            echo '<div class="phdr"><b>发件箱</b></div>';
            echo "<form action='pradd.php?act=delch' method='post'>";
            $i = 0;
            while ($res = $req->fetch()) {
                if ($res['chit'] == "no") {
                    echo '<div class="gmenu">';
                }
                else {
                    echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                }
                echo '<input type="checkbox" name="delch[]" value="' . $res['id'] . '"/>收件人：<a href="pradd.php?id=' . $res['id'] . '&amp;act=readout">' . $res['user'] . '</a>';
                $vrp = $res['time'] + $set_user['sdvig'] * 3600;
                echo '&nbsp;<span class="gray">(' . date("Y-m-d H:i", $vrp) . ')<br/>主题：</span> ' . $res['temka'] . '<br/>';
                if (!empty ($res['attach'])) {
                    echo "+ 附件<br/>";
                }
                echo '</div>';
                ++$i;
            }
            if ($total > 0) {
                echo '<div class="rmenu"><input type="submit" value="删除所选"/></div>';
            }
            echo '</form>';
            echo '<div class="phdr">总计：' . $total . '</div>';
            if ($total > $kmess) {
                echo '<p>' . pagenav('pradd.php?act=out&amp;', $start, $total, $kmess) . '</p>';
                echo '<p><form action="pradd.php?act=out" method="post"><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
            }
            if ($total > 0) {
                echo "<a href='pradd.php?act=delout&amp;token=" . csrf_token() . "'>清空发件箱</a><br/>";
            }
            break;

        case 'readout' :
            require_once ("../incfiles/head.php");
            $messages1 = db_query("select * from `privat` where author=? and type='out' and id=?", array ($login, $id));
            $massiv1 = $messages1->fetch();
            if (!$massiv1) {
                echo "错误！<br/><a href='pradd.php?act=out'>返回发件箱</a><br/>";
                break;
            }
            $mass = db_query("select * from `users` where `name`=?", array ($massiv1['user']))->fetch();
            $text = $massiv1['text'];
            $text = tags($text);
            if ($set_user['smileys'])
                $text = smileys($text, $rights >= 1 ? 1 : 0);
            echo "<p>收件人：" . ($mass ? "<a href='anketa.php?id=" . $mass['id'] . "'>$massiv1[user]</a>" : $massiv1['user']) . "<br/>";
            $vrp = $massiv1['time'] + $set_user['sdvig'] * 3600;
            echo "(" . date("Y-m-d H:i", $vrp) . ")</p><p><div class='b'>主题：$massiv1[temka]<br/></div>内容：$text</p>";
            if (!empty ($massiv1['attach'])) {
                echo "<p>附件：$massiv1[attach]</p>";
            }
            echo "<hr /><p><a href='pradd.php?act=delmess&amp;del=" . $massiv1['id'] . "&amp;token=" . csrf_token() . "'>删除</a></p>";
            break;

        default :
            require_once ("../incfiles/head.php");
            break;
    }

    echo "<p><a href='../index.php?act=cab'>个人中心</a><br/>";
    echo "<a href='pradd.php?act=write'>写私信</a></p>";
} else {
    require_once ("../incfiles/head.php");
    echo display_error('仅限注册用户访问');
}

require_once ('../incfiles/end.php');

?>