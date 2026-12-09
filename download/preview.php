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

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
if (isset ($_POST['submit'])) {
    $razmer = max(32, min(320, intval($_POST['razmer'] ?? 50)));
    $_SESSION['razm'] = $razmer;
    echo "当前会话期间，<br/>图片预览的最大尺寸已设为 <br/>$razmer*$razmer px<br/>";
}
else {
    echo "<form action='?act=preview' method='post'>
	请选择图片预览尺寸：<br/><select title='图片显示的最大尺寸' name='razmer'>";
    if (!empty ($_SESSION['razm'])) {
        $realr = $_SESSION['razm'];
        echo "<option value='" . $realr . "'>" . $realr . "*" . $realr . "</option>";
    }
    echo
    "<option value='32'>32*32</option>
<option value='50'>50*50</option>
<option value='64'>64*64</option>
<option value='80'>80*80</option>
<option value='100'>100*100</option>
<option value='120'>120*120</option>
<option value='160'>160*160</option>
<option value='200'>200*200</option>
	</select><br/>
<input type='submit' name='submit' value='确定'/></form>";
}
echo "&#187;<a href='?'>返回下载区</a><br/>";

?>