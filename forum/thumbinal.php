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

$file = 'files/' . basename(str_replace("\0", '', $_GET['file'] ?? ''));
$im = is_file($file) ? @imagecreatefromstring(file_get_contents($file)) : false;
if (!$im) {
    http_response_code(404);
    exit;
}

$razm = 50;
$width = imagesx($im);
$height = imagesy($im);
$x_ratio = $razm / $width;
$y_ratio = $razm / $height;
if (($width <= $razm) && ($height <= $razm)) {
    $tn_width = $width;
    $tn_height = $height;
}
else
    if (($x_ratio * $height) < $razm) {
        $tn_height = (int) ceil($x_ratio * $height);
        $tn_width = $razm;
    }
    else {
        $tn_width = (int) ceil($y_ratio * $width);
        $tn_height = $razm;
}
$im1 = imagecreatetruecolor($tn_width, $tn_height);
imagecopyresized($im1, $im, 0, 0, 0, 0, $tn_width, $tn_height, $width, $height);
ob_start();
imageJpeg($im1, NULL, 60);
header("Content-Type: image/jpeg");
header('Content-Disposition: inline; filename=thumbinal.jpg');
header('Content-Length: ' . ob_get_length());
ob_end_flush();

?>