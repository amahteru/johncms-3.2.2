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

$headmod = 'anketa';
$textl = '编辑个人资料';
require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');
require_once ('../incfiles/class_upload.php');

if (!$user_id) {
    echo display_error('仅限注册用户访问');
    require_once ('../incfiles/end.php');
    exit;
}

if ($id && $id != $user_id && $rights >= 7) {
    $req = db_query("SELECT * FROM `users` WHERE `id` = ? LIMIT 1", array ($id));
    if ($req->rowCount()) {
        $user = $req->fetch();
        if ($user['rights'] > $datauser['rights'] || ($user['rights'] == $datauser['rights'] && $rights < 9)) {
            echo display_error('您无权编辑职位不低于您的用户的资料');
            require_once ('../incfiles/end.php');
            exit;
        }
    }
    else {
        echo display_error('该用户不存在');
        require_once ('../incfiles/end.php');
        exit;
    }
}
else {
    $id = false;
    $user = $datauser;
}

switch ($act) {
    case 'up_avatar' :
        echo '<div class="phdr"><b>上传头像</b></div>';
        if (isset ($_POST['submit'])) {
            $handle = new upload($_FILES['imagefile']);
            if ($handle->uploaded) {
                $handle->file_new_name_body = $user['id'];
                $handle->allowed = array('image/jpeg', 'image/gif', 'image/png');
                $handle->file_max_size = 1024 * $flsz;
                $handle->file_overwrite = true;
                $handle->image_resize = true;
                $handle->image_x = 32;
                $handle->image_y = 32;
                $handle->image_convert = 'png';
                $handle->process('../files/avatar/');
                if ($handle->processed) {
                    echo '<div class="gmenu"><p>头像上传成功<br /><a href="my_data.php?id=' . $user['id'] . '">继续</a></p></div>';
                    echo '<div class="phdr"><a href="anketa.php?id=' . $user['id'] . '">返回个人资料</a></div>';
                }
                else {
                    echo display_error($handle->error);
                }
                $handle->clean();
            }
        }
        else {
            echo '<form enctype="multipart/form-data" method="post" action="my_images.php?act=up_avatar&amp;id=' . $user['id'] . '"><div class="menu"><p>';
            echo '选择图片：<br /><input type="file" name="imagefile" value="" />';
            echo '<input type="hidden" name="MAX_FILE_SIZE" value="' . (1024 * $flsz) . '" />';
            echo '</p><p><input type="submit" name="submit" value="上传" />';
            echo '</p></div></form>';
            echo '<div class="phdr"><small>支持上传 JPG、JPEG、PNG、GIF 格式图片<br />文件大小不得超过 ' . $flsz . ' KB。<br />';
            echo '无论原图分辨率如何，都会自动调整为 32×32 像素<br />';
            echo '新图片将替换原有头像（如有）。<br />';
            echo '为获得最佳效果，建议上传正方形图片</small></div>';
        }
        break;

    case 'up_photo' :
        echo '<div class="phdr"><b>上传照片</b></div>';
        if (isset ($_POST['submit'])) {
            $handle = new upload($_FILES['imagefile']);
            if ($handle->uploaded) {
                $handle->file_new_name_body = $user['id'];
                $handle->allowed = array('image/jpeg', 'image/gif', 'image/png');
                $handle->file_max_size = 1024 * $flsz;
                $handle->file_overwrite = true;
                $handle->image_resize = true;
                $handle->image_x = 320;
                $handle->image_ratio_y = true;
                $handle->image_convert = 'jpg';
                $handle->process('../files/photo/');
                if ($handle->processed) {
                    $handle->file_new_name_body = $user['id'] . '_small';
                    $handle->file_overwrite = true;
                    $handle->image_resize = true;
                    $handle->image_x = 100;
                    $handle->image_ratio_y = true;
                    $handle->image_convert = 'jpg';
                    $handle->process('../files/photo/');
                    if ($handle->processed) {
                        echo '<div class="gmenu"><p>照片上传成功<br /><a href="my_data.php?id=' . $user['id'] . '">继续</a></p></div>';
                        echo '<div class="phdr"><a href="anketa.php?id=' . $user['id'] . '">返回个人资料</a></div>';
                    }
                    else {
                        echo display_error($handle->error);
                    }
                }
                else {
                    echo display_error($handle->error);
                }
                $handle->clean();
            }
        }
        else {
            echo '<form enctype="multipart/form-data" method="post" action="my_images.php?act=up_photo&amp;id=' . $user['id'] . '"><div class="menu"><p>';
            echo '选择图片：<br /><input type="file" name="imagefile" value="" />';
            echo '<input type="hidden" name="MAX_FILE_SIZE" value="' . (1024 * $flsz) . '" />';
            echo '</p><p><input type="submit" name="submit" value="上传" />';
            echo '</p></div></form>';
            echo '<div class="phdr"><small>支持上传 JPG、JPEG、PNG、GIF 格式图片<br />文件大小不得超过 ' . $flsz . ' KB。<br />';
            echo '无论原图分辨率如何，宽度都会自动调整为 320 像素<br />';
            echo '新图片将替换原有照片（如有）</small></div>';
        }
        break;
}

require_once ('../incfiles/end.php');

?>