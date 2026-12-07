<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
if (isset ($_POST['submit'])) {
    if (!empty ($_POST['razmer'])) {
        $razmer = intval($_POST['razmer']);
    }
    $_SESSION['razm'] = $razmer;
    echo "本次会话期间 <br/>图片最大尺寸为 <br/>浏览时 $razmer*$razmer px<br/>";
}
else {
    echo "<form action='?act=preview' method='post'>
	选择图片的浏览尺寸：<br/><select title='图片显示的最大尺寸' name='razmer'>";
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
<input type='submit' name='submit' value='ok'/></form>";
}
echo "&#187;<a href='?'>返回下载区</a><br/>";

?>