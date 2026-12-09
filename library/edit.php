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

defined('_IN_JOHNCMS') or die('Error: restricted access');

if ($rights == 5 || $rights >= 6) {
    if ($_GET['id'] == "" || $_GET['id'] == "0") {
        echo "错误<br/><a href='index.php?'>返回文库</a><br/>";
        require_once ('../incfiles/end.php');
        exit;
    }
    $req = db_query("SELECT * FROM `lib` WHERE `id` = ?", array ($id));
    $ms = $req->fetch();
    if (isset ($_POST['submit'])) {
        switch ($ms['type'] ?? null) {
            case "bk" :
                if (empty ($_POST['name'])) {
                    echo '<p>错误！<br />您未输入标题！<br/><a href="index.php?act=edit&amp;id=' . $id . '">重试</a></p>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
                if (empty ($_POST['text'])) {
                    echo '<p>错误！<br />您未输入正文<br/><a href="index.php?act=edit&amp;id=' . $id . '">重试</a></p>';
                    require_once ('../incfiles/end.php');
                    exit;
                }
                $text = trim($_POST['text']);
                $autor = isset ($_POST['autor']) ? check(trim($_POST['autor'])) : '';
                $count = isset ($_POST['count']) ? abs(intval($_POST['count'])) : '0';
                if (!empty ($_POST['anons'])) {
                    $anons = mb_substr(trim($_POST['anons']), 0, 100);
                }
                else {
                    $anons = mb_substr($text, 0, 100);
                }
                db_query("UPDATE `lib` SET
				`name` = ?,
				`announce` = ?,
				`text` = ?,
				`avtor` = ?,
				`count` = ?
				WHERE `id` = ?", array (mb_substr(trim($_POST['name']), 0, 100), $anons, $text, $autor, $count, $id));
                if (is_file('files/' . $id . '.jar'))
                    unlink('files/' . $id . '.jar');
                if (is_file('files/' . $id . '.jad'))
                    unlink('files/' . $id . '.jad');
                header('location: index.php?id=' . $id);
                break;

            case "cat" :
                $text = check($_POST['text']);
                if (!empty ($_POST['user'])) {
                    $user = intval($_POST['user']);
                }
                else {
                    $user = 0;
                }
                $mod = intval($_POST['mod']);
                db_query("UPDATE `lib` SET
				`text` = ?,
				`ip` = ?,
				`soft` = ?
				WHERE `id` = ?", array ($text, $mod, $user, $id));
                header('location: index.php?id=' . $id);
                break;

            default :
                $text = check($_POST['text']);
                db_query("update `lib` set text=? where id=?", array ($text, $id));
                header('location: index.php?id=' . ($ms['refid'] ?? 0));
                break;
        }
    }
    else {
        switch ($ms['type'] ?? null) {
            case 'bk' :
                echo '<div class="phdr"><b>编辑文章</b></div>';
                echo '<form action="index.php?act=edit&amp;id=' . $id . '" method="post">';
                echo '<div class="menu"><p><u>标题</u><br /><input type="text" name="name" value="' . htmlentities($ms['name'], ENT_QUOTES, 'UTF-8') . '"/></p>';
                echo '<p><u>摘要</u><br /><small>如果留空，系统将自动生成摘要</small><br/><input type="text" name="anons" value="' . htmlentities($ms
                ['announce'], ENT_QUOTES, 'UTF-8') . '"/></p>';
                echo '<p><u>正文</u><br/><textarea rows="5" name="text">' . htmlentities($ms['text'], ENT_QUOTES, 'UTF-8') . '</textarea></p></div>';
                echo '<div class="rmenu"><p><u>作者</u><br /><input type="text" name="autor" value="' . $ms['avtor'] . '"/></p>';
                echo '<p><u>阅读次数</u><br /><input type="text" name="count" value="' . $ms['count'] . '" size="4"/></p></div>';
                echo '<div class="bmenu"><input type="submit" name="submit" value="确定"/></div></form>';
                echo '<p><a href="index.php?id=' . $id . '">返回</a></p>';
                break;

            case "komm" :
                echo "编辑评论<br/><form action='index.php?act=edit&amp;id=" . $id . "' method='post'>编辑：<br/><input type='text' name='text' value='" . $ms['text'] .
                "'/><br/><input type='submit' name='submit' value='确定'/></form><br/><a href='index.php?id=" . $ms['refid'] . "'>返回</a><br/>";
                break;

            case "cat" :
                echo "编辑分类<br/><form action='index.php?act=edit&amp;id=" . $id . "' method='post'>编辑：<br/><input type='text' name='text' value='" . $ms['text'] .
                "'/><br/>分类类型（为避免异常，更改类型前请先清空该分类！！！）：<br/><select name='mod'>";
                if ($ms['ip'] == 1) {
                    echo "<option value='1'>分类</option><option value='0'>文章</option>";
                }
                else {
                    echo "<option value='0'>文章</option><option value='1'>分类</option>";
                }
                echo "</select><br/>";
                if ($ms['soft'] == 1) {
                    echo "允许用户添加自己的文章<br/><input type='checkbox' name='user' value='1' checked='checked' /><br/>";
                }
                else {
                    echo "允许用户添加自己的文章<br/><input type='checkbox' name='user' value='1'/><br/>";
                }
                echo "<input type='submit' name='submit' value='确定'/></form><br/><a href='index.php?id=" . $ms['refid'] . "'>返回</a><br/>";
                break;
        }
    }
}
else {
    header("location: index.php");
}

?>