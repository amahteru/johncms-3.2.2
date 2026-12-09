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

$base_dir = realpath(__DIR__ . '/files');
$raw_file = (isset($_GET['file']) && is_string($_GET['file'])) ? $_GET['file'] : '';
$file = basename($raw_file);
$target = ($base_dir !== false && $file !== '' && $file === $raw_file && strpos($raw_file, "\0") === false) ? realpath($base_dir . DIRECTORY_SEPARATOR . $file) : false;
if ($target === false || !is_file($target) || strpos($target, $base_dir . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(404);
    exit;
}

$sizs = @GetImageSize($target);
if (!$sizs || empty($sizs[0]) || empty($sizs[1])) {
    http_response_code(404);
    exit;
}
$razm = 50;
$width = $sizs[0];
$height = $sizs[1];
$x_ratio = $razm / $width;
$y_ratio = $razm / $height;
if (($width <= $razm) && ($height <= $razm)) {
    $tn_width = (int) $width;
    $tn_height = (int) $height;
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
$im = false;
switch ($sizs[2]) {
    case IMAGETYPE_GIF :
        $im = @ImageCreateFromGIF($target);
        break;
    case IMAGETYPE_JPEG :
        $im = @ImageCreateFromJPEG($target);
        break;
    case IMAGETYPE_PNG :
        $im = @ImageCreateFromPNG($target);
        break;
}
if (!$im) {
    http_response_code(404);
    exit;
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