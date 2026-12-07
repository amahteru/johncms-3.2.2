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
$headmod = 'ignor';
$textl = 'Игнор-лист';
require_once ("../incfiles/core.php");
require_once ("../incfiles/head.php");
if (!empty ($_SESSION['uid'])) {
    if (!empty ($_GET['act'])) {
        $act = $_GET['act'];
    }
    switch ($act) {
        case "add" :
            echo '<div class="phdr">Добавить в игнор</div>';
            echo "<form action='ignor.php?act=edit&amp;add=1' method='post'>
	 Введите ник<br/>";
            echo "<input type='text' name='nik' value='' /><br/>
 <input type='submit' value='Добавить' />
  </form>";
            echo '<p><a href="ignor.php">В список</a><br/>';
            break;

        case "edit" :
            if (!empty ($_POST['nik'])) {
                $nik = check($_POST['nik']);
            }
            elseif (!empty ($_GET['nik'])) {
                $nik = check($_GET['nik']);
            }
            else {
                if (empty ($_GET['id'])) {
                    echo "Ошибка!<br/><a href='ignor.php'>В список</a><br/>";
                    require_once ("../incfiles/end.php");
                    exit;
                }
                $nk = db_query("select * from `users` where id=?", array ($id));
                $nk1 = $nk->fetch();
                $nik = $nk1['name'] ?? null;
            }
            $add = empty($_GET['add']) ? 0 : intval($_GET['add']);
            $adc = db_query("select * from `privat` where me=? and ignor=?", array ($login, $nik));
            $adc1 = $adc->rowCount();
            $addc = db_query("select * from `users` where name=?", array ($nik));
            $addc2 = $addc->fetch();
            $addc1 = $addc->rowCount();
            if ($add == 1) {
                if (($addc2['rights'] ?? null) >= 1 || empty($nik)) {
                    echo '<p>Администрацию нельзя в игнор!!!<br/><a href="ignor.php">В список</a></p>';
                    require_once ("../incfiles/end.php");
                    exit;
                }
                if ($adc1 == 0) {
                    if ($addc1 == 1) {
                        db_query("insert into `privat` values(0,'','',?,'','','','','0',?,'',?,'')", array ($realtime, $login, $nik));
                        echo "Юзер добавлен в игнор<br/>";
                    }
                    else {
                        echo "Данный логин отсутствует в базе данных<br/>";
                    }
                }
                else {
                    echo "Данный логин уже есть в Вашем игноре<br/>";
                }
            }
            else {
                if ($adc1 == 1) {
                    if ($addc1 == 1) {
                        db_query("delete from `privat` where me=? and ignor=?", array ($login, $nik));
                        echo "Юзер удалён из игнора<br/>";
                    }
                    else {
                        echo "Данный логин отсутствует в базе данных<br/>";
                    }
                }
                else {
                    echo "Этого логина нет в Вашем игноре<br/>";
                }
            }
            echo "<p><a href='?'>В список</a><br />";
            break;

        case 'del' :
            $req = db_query("SELECT * FROM `privat` WHERE `id`=? AND `me`=?", array ($id, $login));
            $res = $req->fetch();
            if ($req->rowCount() == 1) {
                db_query("DELETE FROM `privat` WHERE `id`=?", array ($id));
                echo '<p>Юзер <b>' . $res['ignor'] . '</b> удалён из игнора</p>';
            }
            else {
                echo '<p>Ошибка</p>';
            }
            echo '<p><a href="?">Игнор-лист</a><br />';
            break;

        default :
            echo '<div class="phdr">Игнор-лист</div>';
            $ig = db_query("select * from `privat` where me=? and ignor!=''", array ($login));
            $colig = $ig->rowCount();
            while ($mass = $ig->fetch()) {
                $uz = db_query("select * from `users` where name=?", array ($mass['ignor']));
                $mass1 = $uz->fetch();
                echo '<div class="menu">' . $mass['ignor'];
                $ontime = $mass1['lastdate'] ?? null;
                $ontime2 = $ontime + 300;
                if ($realtime > $ontime2) {
                    echo '<font color="#FF0000"> [Off]</font>';
                }
                else {
                    echo '<font color="#00AA00"> [ON]</font>';
                }
                echo ' <a href="ignor.php?act=del&amp;id=' . $mass['id'] . '">[X]</a></div>';
            }
            echo '<p><a href="?act=add">Добавить юзера в игнор</a><br />';
            break;
    }
}

echo "<a href='../index.php?act=cab'>В кабинет</a></p>";
require_once ("../incfiles/end.php");

?>