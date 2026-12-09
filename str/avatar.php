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
// За основу взят модуль смайлов от Suliman, доработка AlkatraZ               //
////////////////////////////////////////////////////////////////////////////////
*/

define('_IN_JOHNCMS', 1);

$textl = '头像';

require_once ('../incfiles/core.php');
require_once ('../incfiles/head.php');

if (!$user_id) {
    echo display_error('仅限注册用户访问');
    require_once ('../incfiles/end.php');
    exit;
}

switch ($act) {
    case 'choice' :
        $ava = intval($_GET['ava'] ?? 0);
        $cat = intval($_GET['cat'] ?? 0);
        $av = '../avatars/' . $cat . '/' . $ava . '.png';
        if (!csrf_check() || !$ava || !$cat || !is_file($av)) {
            echo '<p>错误！<br/><a href="avatar.php">返回分类</a></p>';
            break;
        }
        copy($av, '../files/avatar/' . $user_id . '.png');
        echo '<p>头像设置成功！<br /><a href="my_data.php?id=' . $user_id . '">继续</a><br/><a href="avatar.php">返回分类</a></p>';
        break;

    case 'cat' :
        if (!$id || !is_dir($rootpath . 'avatars/' . $id)) {
            echo '<p>错误！<br/><a href="avatar.php">返回分类</a></p>';
            require_once ('../incfiles/end.php');
            exit;
        }
        echo '<div class="phdr">头像：<b>' . htmlentities(file_get_contents($rootpath . 'avatars/' . $id . '/name.dat'), ENT_QUOTES, 'utf-8') . '</b></div>';
        $array = glob($rootpath . 'avatars/' . $id . '/*.png');
        $total = count($array);
        $end = $start + $kmess;
        if ($end > $total)
            $end = $total;
        if ($total > 0) {
            for ($i = $start; $i < $end; $i++) {
                $ava = preg_replace('#^' . $rootpath . 'avatars/' . $id . '/(.*?).png$#isU', '$1', $array [$i], 1);
                echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
                echo '<img src="' . $array [$i] . '" alt="" /> - <a href="avatar.php?act=choice&amp;cat=' . $id . '&amp;ava=' . $ava . '&amp;token=' . csrf_token() . '">选择</a></div>';
            }
        }
        else {
            echo '该分类下暂无头像！<br/>';
        }
        echo '<div class="phdr">共 ' . $total . ' 个</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('avatar.php?act=cat&amp;id=' . $id . '&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="avatar.php" method="get"><input type="hidden" value="cat" name="act" /><input type="hidden" value="' . $id .
            '" name="id" /><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
        }
        echo '<p><a href="avatar.php">返回分类</a></p>';
        break;

    default :
        if (empty ($_SESSION['refsm'])) {
            $_SESSION['refsm'] = htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '', ENT_QUOTES, 'UTF-8');
        }
        echo '<div class="phdr"><b>头像图库</b></div>';
        $dir = glob($rootpath . 'avatars/*', GLOB_ONLYDIR);
        $total_dir = count($dir);
        for ($i = 0; $i < $total_dir; $i++) {
            echo is_int($i / 2) ? '<div class="list1">' : '<div class="list2">';
            echo '<a href="avatar.php?act=cat&amp;id=' . preg_replace('#^' . $rootpath . 'avatars/#isU', '', $dir[$i], 1) . '">' . htmlentities(file_get_contents($dir[$i] . '/name.dat'), ENT_QUOTES, 'utf-8') . '</a> (' . (int) count(glob($dir
            [$i] . '/*.png')) . ')</div>';
        }
        echo '<div class="phdr"><a href="' . $_SESSION['refsm'] . '">返回</a></div>';
        break;
}

require_once ('../incfiles/end.php');

?>