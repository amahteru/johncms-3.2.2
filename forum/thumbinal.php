<?php

function format($name) {
    $f1 = strrpos($name, ".");
    if ($f1 === false) {
        return '';
    }
    $f2 = substr($name, $f1 + 1, 999);
    $fname = strtolower($f2);
    return $fname;
}

$base_dir = realpath(__DIR__ . '/files');
$raw_file = (isset($_GET['file']) && is_string($_GET['file'])) ? $_GET['file'] : '';
$file = basename($raw_file);

if ($base_dir === false || $raw_file === '' || $file !== $raw_file || $file === '.' || $file === '..' || strpos($raw_file, "\0") !== false || strpos($raw_file, '/') !== false || strpos($raw_file, '\\') !== false) {
    http_response_code(404);
    exit;
}

$target = realpath($base_dir . DIRECTORY_SEPARATOR . $file);
if ($target === false || !is_file($target) || strpos($target, $base_dir . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(404);
    exit;
}

$att_ext = strtolower(format($target));
$pic_ext = array('gif', 'jpg', 'jpeg', 'png');
if (!in_array($att_ext, $pic_ext, true)) {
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
switch ($att_ext) {
    case "gif" :
        $im = @ImageCreateFromGIF($target);
        break;
    case "jpg" :
        $im = @ImageCreateFromJPEG($target);
        break;
    case "jpeg" :
        $im = @ImageCreateFromJPEG($target);
        break;
    case "png" :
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