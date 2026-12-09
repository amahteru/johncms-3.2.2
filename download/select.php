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
if (!empty ($_GET['cat'])) {
    $cat = abs(intval($_GET['cat']));
    provcat($cat);
    if ($rights == 4 || $rights >= 6) {
        echo
        "<form action='?act=upl' method='post' enctype='multipart/form-data'>
         选择文件（最大 $flsz KB）：<br/>
         <input type='file' name='fail'/><br/>
         截图：<br/>
         <input type='file' name='screens'/><hr/>
适用于 Opera Mini：<br/><input name='fail1' value =''/>&nbsp;<br/>
<a href='op:fileselect'>选择文件</a>
<br/><input name='screens1' value =''/>&nbsp;<br/>
<a href='op:fileselect'>选择图片</a><hr/>
描述：<br/>
       <textarea name='opis'></textarea><br/>
         另存为（不含扩展名）：<br/>
         <input type='text' name='newname'/><br/>
<input type='hidden' name='cat' value='"
        . $cat . "'/>
         <input type='submit' value='上传'/><br/>
         </form>";
    }
    else {
        echo "无权访问！<br/>";
    }
    echo "&#187;<a href='?cat=" . $cat . "'>返回</a><br/>";
}
else {
    echo "错误：未选择分类<br/>";
}

?>