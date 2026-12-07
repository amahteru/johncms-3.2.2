<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if (isset ($_POST['submit'])) {
    if (!empty ($_POST['simvol'])) {
        $simvol = intval($_POST['simvol']);
    }
    $_SESSION['symb'] = $simvol;
    echo "本次会话期间 <br/>每页字符数已设为： $simvol <br/>";
}
else {
    echo "<form action='?act=symb' method='post'>
	选择每页字符数：<br/><select name='simvol'>";
    if (!empty ($_SESSION['symb'])) {
        $realr = $_SESSION['symb'];
        echo "<option value='" . $realr . "'>" . $realr . "</option>";
    }
    echo
    "<option value='500'>500</option>
<option value='1000'>1000</option>
<option value='2000'>2000</option>
<option value='3000'>3000</option>
<option value='4000'>4000</option>
	</select><br/>
<input type='submit' name='submit' value='ok'/></form>";
}
echo "&#187;<a href='?'>返回分类</a><br/>";

?>