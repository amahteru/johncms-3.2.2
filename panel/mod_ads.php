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
// Рекламный модуль от FlySelf
*/

defined('_IN_JOHNADM') or die('Error: restricted access');

if ($rights < 7) {
    echo display_error('无权访问');
    require_once ('../incfiles/end.php');
    exit;
}

$array = array(2 => 'font-weight: bold;', 3 => 'font-style:italic;', 4 => 'text-decoration:underline;', 5 => 'font-weight: bold;font-style:italic;', 6 => 'font-weight: bold;text-decoration:underline;', 7 =>
'font-style:italic;text-decoration:underline;', 9 => 'font-weight: bold;font-style:italic;text-decoration:underline;');
$from = isset ($_GET['from']) ? $_GET['from'] : '';
$ref = trim((string) ($_SERVER['HTTP_REFERER'] ?? ''));
$home_prefix = rtrim($home, '/') . '/';
if ($ref === '' || strpos($ref, $home_prefix) !== 0 || preg_match('/[\r\n]/', $ref))
    $ref = 'index.php?act=mod_ads';
switch ($from) {
    case 'recovery' :
        $total = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `id` = ?", array ($id))->fetchColumn();
        if ($total == 0) {
            echo '<p>您未选择任何项目<br/><a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;

        }
        if (isset ($_GET['yes']) && csrf_check()) {
            db_query("UPDATE `cms_ads` SET `to`='0' WHERE `id`=?", array ($id));
            header('Location: ' . (!empty($_SESSION['ads_prd']) ? $_SESSION['ads_prd'] : 'index.php?act=mod_ads'));
            exit;
        }
        else {
            $_SESSION['ads_prd'] = $ref;
            echo '<p>确定要恢复该链接吗？</p>';
            echo '<p><a href="index.php?act=mod_ads&amp;from=recovery&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">是</a> | <a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">否</a></p>';

        }
        break;

    case 'to' :
        $total = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `id` = ?", array ($id))->fetchColumn();
        if ($total == 0) {
            echo '<p>您未选择任何项目<br/><a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;

        }
        if (isset ($_GET['yes']) && csrf_check()) {
            db_query("UPDATE `cms_ads` SET `to`='1' WHERE `id`=?", array ($id));
            header('Location: ' . (!empty($_SESSION['ads_prd']) ? $_SESSION['ads_prd'] : 'index.php?act=mod_ads'));
            exit;
        }
        else {
            $_SESSION['ads_prd'] = $ref;
            echo '<p>确定要隐藏该链接吗？</p>';
            echo '<p><a href="index.php?act=mod_ads&amp;from=to&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">是</a> | <a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">否</a></p>';

        }
        break;

    case 'del' :
        $total = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `id` = ?", array ($id))->fetchColumn();
        if ($total == 0) {
            echo '<p>您未选择要删除的项目<br/><a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;

        }
        if (isset ($_GET['yes']) && csrf_check()) {
            db_query("DELETE FROM `cms_ads` WHERE `id`=?", array ($id));
            header('Location: ' . (!empty($_SESSION['ads_prd']) ? $_SESSION['ads_prd'] : 'index.php?act=mod_ads'));
            exit;
        }
        else {
            $_SESSION['ads_prd'] = $ref;
            echo '<p>确定要删除该链接吗？</p>';
            echo '<p><a href="index.php?act=mod_ads&amp;from=del&amp;id=' . $id . '&amp;yes&amp;token=' . csrf_token() . '">是</a> | <a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">否</a></p>';

        }
        break;

    case 'edit' :
        $req = db_query("SELECT * FROM `cms_ads` WHERE `id` = ? LIMIT 1", array ($id));
        if (!$req->rowCount()) {
            echo '<p>您未选择要编辑的项目<br/><a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;

        }
        $arr = $req->fetch();
        if (isset ($_POST['submit'])) {
            $error = '';
            $color = '';
            if (empty ($_POST['link']) || empty ($_POST['name']))
                $error = '<div>请填写必填字段。</div>';
            $old = $rights > 0 ? 15 : 30;
            $spam = $datauser['lastpost'] > ($realtime - $old) ? 1 : false;
            if ($spam)
                $error = $error . '<div><b>防灌水限制！</b><br />间隔限制为 ' . $old . ' 秒。</div>';
            if (!empty ($_POST['color'])) {
                $color = mb_substr(trim($_POST['color']), 0, 6);
                if (preg_match("/[^\da-zA-Z_]+/", $color))
                    $error = $error . '<div>颜色包含不允许的字符。</div>';
                if (strlen($color) < 6)
                    $error = $error . '<div>“颜色”字段填写不正确。</div>';
            }
            $type = isset ($_POST['type']) ? abs(intval($_POST['type'])) : 0;
            if ($type > 3 || $type < 0)
                $type = 0;
            $mesto = isset ($_POST['mesto']) ? mb_substr(abs(intval($_POST['mesto'])), 0, 2) : 0;
            if (!empty ($mesto)) {
                $total = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `mesto` = ? AND `type` = ? AND `id` != ?", array ($mesto, $type, $id))->fetchColumn();
                if ($total != 0)
                    $error = $error . '<div>该位置已被占用。</div>';

            }
            if ($error) {
                echo '<div class="b"><b>错误！</b></div>';
                echo '<div class="c">' . $error . '</div>';
                echo '<div class="b"><a href="index.php?act=mod_ads&amp;from=edit&amp;id=' . $id . '">返回</a></div>';
                require_once ("../incfiles/end.php");
                exit;
            }
            $link = trim($_POST['link']);
            $name = trim($_POST['name']);
            $font_1 = isset ($_POST['font_1']) ? 2 : 0;
            $font_2 = isset ($_POST['font_2']) ? 3 : 0;
            $font_3 = isset ($_POST['font_3']) ? 4 : 0;
            $font = $font_1 + $font_2 + $font_3;
            $view = isset ($_POST['view']) ? abs(intval($_POST['view'])) : intval($arr['view']);
            $day = isset ($_POST['day']) ? abs(intval($_POST['day'])) : 0;
            $count = isset ($_POST['count']) ? abs(intval($_POST['count'])) : 0;
            $layout = isset ($_POST['layout']) ? abs(intval($_POST['layout'])) : 0;
            if ($mesto == 0) {
                $total = db_query("SELECT COUNT(*) FROM `cms_ads`")->fetchColumn();
                $req = db_query("SELECT `mesto` FROM `cms_ads` ORDER BY `mesto` DESC LIMIT 1");
                if ($req->rowCount() > 0) {
                    $res = $req->fetch();
                    $mesto = $res['mesto'] + 1;
                }
                else {
                    $mesto = 1;
                }
            }
            db_query("UPDATE `cms_ads` SET
              `type`=?,
              `view`=?,
              `font`=?,
              `mesto`=?,
              `link`=?,
              `name`=?,
              `color`=?,
              `count_link`=?,
              `day`=?,
              `layout`=?,
               `to`='0',
              `time`=? WHERE `id` = ?", array ($type, $view, $font, $mesto, $link, $name, $color, $count, $day, $layout, $realtime, $id));
            db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
            $back = !empty ($_SESSION['ads_prd']) ? $_SESSION['ads_prd'] : 'index.php?act=mod_ads';
            echo '链接修改成功<br /><a href="' . htmlspecialchars($back, ENT_QUOTES, 'UTF-8') . '">继续</a>';
        }
        else {
            echo '<div class="phdr"><b>编辑链接</b></div>
            <form action="index.php?act=mod_ads&amp;from=edit&amp;id=' . $id . '" method="post">
            <div class="menu"><b>链接地址：</b><br /><input type="text" name="link" value="' . htmlentities($arr['link'], ENT_QUOTES, 'UTF-8') . '"/><br />
<b>名称：</b><br />
            <input type="text" name="name" value="' . htmlentities($arr['name'], ENT_QUOTES, 'UTF-8') .
            '"/><br /><small>如需在刷新页面时轮换名称，请用“|”分隔多个名称。</small> <br />
<b>颜色：</b><br />
            <input type="text" name="color" value="'
            . $arr['color'] .
            '"/><br /><small>格式为 FFFFFF，如不需要高亮颜色请留空。</small> <br />
<b>点击次数：</b><br />
            <input type="text" name="count"  value="'
            . $arr['count_link'] .
            '"/><br /><small>达到该点击次数后链接将自动隐藏。0 表示不限制。</small> <br />
<b>天数：</b><br />
            <input type="text" name="day"  value="'
            . $arr['day'] .
            '"/><br /><small>从添加之日起超过该天数后链接将自动隐藏。0 表示不限制。</small> <br />
 <b>排序位置：</b>
            <input type="text" name="mesto" size="2" value="'
            . $arr['mesto'] .
            '"/>
      <br /><small>留空则将链接添加到列表末尾。</small> <br />

</div><div class="gmenu"><b>可见对象：</b><br />
  <input type="radio" name="view" value="0" ' . ($arr['view'] == 0 ? 'checked="checked"' : '') . '/> 所有人<br/>
    <input type="radio" name="view" value="1" ' . ($arr['view'] == 1 ? 'checked="checked"' : '') . '/> 仅游客<br/>
    <input type="radio" name="view" value="2" ' . ($arr['view'] == 2 ? 'checked="checked"' : '') . '/> 仅注册用户<br/>
<b>显示位置：</b><br />
  <input type="radio" name="type" value="0" '
            . ($arr['type'] == 0 ? 'checked="checked"' : '') . '/> Logo 上方<br/>
    <input type="radio" name="type" value="1" ' . ($arr['type'] == 1 ? 'checked="checked"' : '') .
            '/> 用户菜单下方<br/>
    <input type="radio" name="type" value="2" ' . ($arr['type'] == 2 ? 'checked="checked"' : '') . '/> 统计代码上方<br/>
    <input type="radio" name="type" value="3" ' . ($arr[
            'type'] == 3 ? 'checked="checked"' : '') . '/> 统计代码下方<br/>
<b>投放范围：</b><br />
  <input type="radio" name="layout" value="0" ' . ($arr['layout'] == 0 ? 'checked="checked"' : '') .
            '/> 所有页面<br/>
    <input type="radio" name="layout" value="1"  ' . ($arr['layout'] == 1 ? 'checked="checked"' : '') .
            '/> 仅首页<br/>
     <input type="radio" name="layout" value="2"  ' . ($arr['layout'] == 2 ? 'checked="checked"' : '') .
            '/> 除首页外的所有页面<br/>

<b>文字样式：</b><br />
<input type="checkbox" name="font_1" ' . ($arr['font'] == 2 || $arr['font'] == 5 || $arr['font'] == 6 || $arr['font'] == 9 ? 'checked="checked"'
            : '') . '/> <b>粗体</b><br/>
    <input type="checkbox" name="font_2" ' . ($arr['font'] == 3 || $arr['font'] == 5 || $arr['font'] == 7 || $arr['font'] == 9 ? 'checked="checked"' : '') .
            '/>  <i>斜体</i><br/>
     <input type="checkbox" name="font_3"  ' . ($arr['font'] == 4 || $arr['font'] == 7 || $arr['font'] == 6 || $arr['font'] == 9 ? 'checked="checked"' : '') .
            '/>  <u>下划线</u><br/>
 </div>
  <div class="phdr">

     <input type="submit" name="submit" value="编辑" />
   </div>
  </form>';
            $_SESSION['ads_prd'] = $ref;
            echo '<a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a><br /><a href="index.php?act=mod_ads&amp;">广告管理</a>';
        }
        break;

    case 'addlink' :
        if (isset ($_POST['submit'])) {
            $error = '';
            $color = '';
            if (empty ($_POST['link']) || empty ($_POST['name']))
                $error = '<div>请填写必填字段。</div>';
            $old = $rights > 0 ? 15 : 30;
            $spam = $datauser['lastpost'] > ($realtime - $old) ? 1 : false;
            if ($spam)
                $error = $error . '<div><b>防灌水限制！</b><br />间隔限制为 ' . $old . ' 秒。</div>';
            $type = isset ($_POST['type']) ? abs(intval($_POST['type'])) : 0;
            if ($type > 3 || $type < 0)
                $type = 0;
            $mesto = isset ($_POST['mesto']) ? mb_substr(abs(intval($_POST['mesto'])), 0, 2) : 0;
            if (!empty ($mesto)) {
                $total = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `mesto` = ? AND `type` = ?", array ($mesto, $type))->fetchColumn();
                if ($total != 0)
                    $error = $error . '<div>该位置已被占用。</div>';

            }
            if (!empty ($_POST['color'])) {
                $color = mb_substr(trim($_POST['color']), 0, 6);
                if (preg_match("/[^\da-zA-Z_]+/", $color))
                    $error = $error . '<div>颜色包含不允许的字符。</div>';
                if (strlen($color) < 6)
                    $error = $error . '<div>“颜色”字段填写不正确。</div>';
            }
            if ($error) {
                echo '<div class="b"><b>错误！</b></div>';
                echo '<div class="c">' . $error . '</div>';
                echo '<div class="p"><a href="index.php?act=mod_ads&amp;from=addlink">返回</a></div>';
                require_once ("../incfiles/end.php");
                exit;
            }
            $link = trim($_POST['link']);
            $name = trim($_POST['name']);
            $font_1 = isset ($_POST['font_1']) ? 2 : 0;
            $font_2 = isset ($_POST['font_2']) ? 3 : 0;
            $font_3 = isset ($_POST['font_3']) ? 4 : 0;
            $font = $font_1 + $font_2 + $font_3;
            $view = isset ($_POST['view']) ? abs(intval($_POST['view'])) : 0;
            $day = isset ($_POST['day']) ? abs(intval($_POST['day'])) : 0;
            $count = isset ($_POST['count']) ? abs(intval($_POST['count'])) : 0;
            $layout = isset ($_POST['layout']) ? abs(intval($_POST['layout'])) : 0;
            if ($mesto == 0) {
                $total = db_query("SELECT COUNT(*) FROM `cms_ads`")->fetchColumn();
                $req = db_query("SELECT `mesto` FROM `cms_ads` ORDER BY `mesto` DESC LIMIT 1");
                if ($req->rowCount() > 0) {
                    $res = $req->fetch();
                    $mesto = $res['mesto'] + 1;
                }
                else {
                    $mesto = 1;
                }
            }
            db_query("INSERT INTO `cms_ads` SET
              `type`=?,
              `view`=?,
              `font`=?,
              `mesto`=?,
              `link`=?,
              `name`=?,
              `color`=?,
              `count_link`=?,
              `day`=?,
              `layout`=?,
               `to`='0',
              `time`=?", array ($type, $view, $font, $mesto, $link, $name, $color, $count, $day, $layout, $realtime));
            db_query("UPDATE `users` SET `lastpost` = ? WHERE `id` = ?", array ($realtime, $user_id));
            $type_array = array('up_1', 'up_2', 'down_2', 'down_1');
            echo '链接添加成功<br /><a href="index.php?act=mod_ads&amp;from=active&amp;' . $type_array[$type] . '">继续</a>';
        }
        else {
            echo
            '<div class="phdr"><b>添加链接</b></div><form action="index.php?act=mod_ads&amp;from=addlink" method="post"><div class="menu">
<b>链接地址：</b><br />
            <input type="text" name="link" value="http://"/><br />

<b>名称：</b><br />
            <input type="text" name="name"/><br /><small>如需在刷新页面时轮换名称，请用“|”分隔多个名称。</small> <br />
<b>颜色：</b><br />
            <input type="text" name="color"/><br /><small>格式为 FFFFFF，如不需要高亮颜色请留空。</small> <br />

<b>点击次数：</b><br />
            <input type="text" name="count" value="0"/><br /><small>达到该点击次数后链接将自动隐藏。0 表示不限制。</small> <br />

<b>天数：</b><br />
            <input type="text" name="day" value="0"/><br /><small>从添加之日起超过该天数后链接将自动隐藏。0 表示不限制。</small> <br />
 <b>排序位置：</b>
            <input type="text" name="mesto" size="2"/>
      <br /><small>留空则将链接添加到列表末尾。</small> <br />

</div><div class="gmenu"><b>可见对象：</b><br />
  <input type="radio" name="view" value="0" checked="checked"/> 所有人<br/>
    <input type="radio" name="view" value="1" /> 仅游客<br/>
     <input type="radio" name="view" value="2" /> 仅注册用户<br/>
<b>显示位置：</b><br />
  <input type="radio" name="type" value="0" checked="checked"/> Logo 上方<br/>
    <input type="radio" name="type" value="1" /> 用户菜单下方<br/>
    <input type="radio" name="type" value="2" /> 统计代码上方<br/>
    <input type="radio" name="type" value="3" /> 统计代码下方<br/>
   <b>投放范围：</b><br />
  <input type="radio" name="layout" value="0" checked="checked"/> 所有页面<br/>
    <input type="radio" name="layout" value="1" /> 仅首页<br/>
     <input type="radio" name="layout" value="2" /> 除首页外的所有页面<br/>

<b>文字样式：</b><br />
<input type="checkbox" name="font_1"/> <b>粗体</b><br/>
    <input type="checkbox" name="font_2"/> <i>斜体</i><br/>
     <input type="checkbox" name="font_3"/> <u>下划线</u><br/>
 </div>
  <div class="phdr">

     <input type="submit" name="submit" value="添加" />
   </div>
  </form>';

            echo '<p><a href="index.php?act=mod_ads&amp;from=active">显示中的链接</a><br /><a href="index.php?act=mod_ads&amp;">广告管理</a></p>';
        }
        break;

    case 'down' :
        if ($id && csrf_check()) {
            $req = db_query("SELECT `mesto`, `type` FROM `cms_ads` WHERE `id` = ?", array ($id));
            if ($req->rowCount() > 0) {
                $res = $req->fetch();
                $mesto = $res['mesto'];
                $req = db_query("SELECT * FROM `cms_ads` WHERE `mesto` > ? AND `type` = ? ORDER BY `mesto` ASC", array ($mesto, $res['type']));
                if ($req->rowCount() > 0) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $mesto2 = $res['mesto'];
                    db_query("UPDATE `cms_ads` SET `mesto` = ? WHERE `id` = ?", array ($mesto2, $id));
                    db_query("UPDATE `cms_ads` SET `mesto` = ? WHERE `id` = ?", array ($mesto, $id2));
                }
            }
        }
        header('Location: ' . $ref);
        exit;
        break;

    case 'up' :
        if ($id && csrf_check()) {
            $req = db_query("SELECT `mesto`, `type` FROM `cms_ads` WHERE `id` = ?", array ($id));
            if ($req->rowCount() > 0) {
                $res = $req->fetch();
                $mesto = $res['mesto'];
                $req = db_query("SELECT * FROM `cms_ads` WHERE `mesto` < ? AND `type` = ? ORDER BY `mesto` DESC", array ($mesto, $res['type']));
                if ($req->rowCount() > 0) {
                    $res = $req->fetch();
                    $id2 = $res['id'];
                    $mesto2 = $res['mesto'];
                    db_query("UPDATE `cms_ads` SET `mesto` = ? WHERE `id` = ?", array ($mesto2, $id));
                    db_query("UPDATE `cms_ads` SET `mesto` = ? WHERE `id` = ?", array ($mesto, $id2));
                }
            }
        }
        header('Location: ' . $ref);
        exit;
        break;

    case 'view' :
        $req = db_query("SELECT * FROM `cms_ads` WHERE `id` = ? LIMIT 1", array ($id));
        if (!$req->rowCount()) {
            echo '<p>您未选择要查看的项目<br/><a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a></p>';
            require_once ("../incfiles/end.php");
            exit;

        }
        $arr = $req->fetch();
        echo '<div class="phdr"><b>查看链接</b></div><div class="b">
            <b>链接地址：</b> <a href="' . htmlentities($arr['link'], ENT_QUOTES, 'UTF-8') . '">' . htmlentities($arr['link'], ENT_QUOTES, 'UTF-8') .
        '</a><br />
            <b>名称：</b>  ' . htmlentities($arr['name'], ENT_QUOTES, 'UTF-8') . '<br />';
        if (!empty ($arr['color']))
            echo '<b>颜色：</b> <span style="color:#' . $arr['color'] . '">' . $arr['color'] . '</span><br />';
        echo '<b>点击次数：</b>  ' . $arr['count'] . '';
        if (!empty ($arr['count_link']))
            echo ' / ' . $arr['count_link'];
        echo '<br />';
        if (!empty ($arr['day']))
            echo ' <b>天数：</b> ' . $arr['day'] . '<br />';
        echo '<b>添加日期：</b>  ' . date('Y-m-d H:i', $arr['time'] + $set_user['sdvig'] * 3600) . '<br />';
        echo '<b>可见对象：</b> ';
        if ($arr['view'] == 0)
            echo '所有人<br/> ';
        elseif ($arr['view'] == 1)
            echo '仅游客<br/> ';
        elseif ($arr['view'] == 2)
            echo '仅注册用户<br/> ';
        echo '<b>显示位置：</b> ';
        $array_type = array('Logo 上方', '用户菜单下方', '统计代码上方', '统计代码下方');
        echo $array_type[$arr['type']] . '<br />';
        echo '<b>投放范围：</b> ';
        if ($arr['layout'] == 0)
            echo '所有页面<br/>';
        elseif ($arr['layout'] == 1)
            echo '仅首页<br/>';
        elseif ($arr['layout'] == 2)
            echo '除首页外的所有页面<br/> ';
        echo '<b>排序位置：</b>  ' . $arr['mesto'] . '<br />';
        echo '<b>文字样式：</b> ';
        if ($arr['font'] == 2 || $arr['font'] == 5 || $arr['font'] == 6 || $arr['font'] == 9)
            echo '<b>粗体</b> ';
        elseif ($arr['font'] == 3 || $arr['font'] == 5 || $arr['font'] == 7 || $arr['font'] == 9)
            echo '<i>I</i> ';
        elseif ($arr['font'] == 4 || $arr['font'] == 7 || $arr['font'] == 6 || $arr['font'] == 9)
            echo '<u>U</u>';
        echo '</div>';
        echo '<a href="' . htmlspecialchars($ref, ENT_QUOTES, 'UTF-8') . '">返回</a><br /><a href="index.php?act=mod_ads&amp;">广告管理</a>';
        break;

    case 'active' :
        if (isset ($_GET['down_1']))
            $_SESSION['abs_link'] = 3;
        elseif (isset ($_GET['down_2']))
            $_SESSION['abs_link'] = 2;
        elseif (isset ($_GET['up_2']))
            $_SESSION['abs_link'] = 1;
        elseif (isset ($_GET['up_1']))
            $_SESSION['abs_link'] = 0;
        echo '<div class="phdr"><b>显示中的链接</b></div><div class="bmenu">';
        $sort = !empty($_SESSION['abs_link']) ? intval($_SESSION['abs_link']) : 0;
        switch ($sort) {
            case '3' :
                echo
                '<a href="index.php?act=mod_ads&amp;from=active&amp;up_1">Logo 上方</a> | <a href="index.php?act=mod_ads&amp;from=active&amp;up_2">用户菜单下方</a> | <a href="index.php?act=mod_ads&amp;from=active&amp;down_2">统计代码上方</a> | 统计代码下方';
                break;
            case '2' :
                echo
                '<a href="index.php?act=mod_ads&amp;from=active&amp;up_1">Logo 上方</a> | <a href="index.php?act=mod_ads&amp;from=active&amp;up_2">用户菜单下方</a>
       | 统计代码上方 | <a href="index.php?act=mod_ads&amp;from=active&amp;down_1">统计代码下方</a>';
                break;
            case '1' :
                echo
                '<a href="index.php?act=mod_ads&amp;from=active&amp;up_1">Logo 上方</a> | 用户菜单下方
       | <a href="index.php?act=mod_ads&amp;from=active&amp;down_2">统计代码上方</a> | <a href="index.php?act=mod_ads&amp;from=active&amp;down_1">统计代码下方</a>';
                break;
            case '1' :
                echo
                '<a href="index.php?act=mod_ads&amp;from=active&amp;up_1">Logo 上方</a> | 用户菜单下方
       | <a href="index.php?act=mod_ads&amp;from=active&amp;down_2">统计代码上方</a> | <a href="index.php?act=mod_ads&amp;from=active&amp;down_1">统计代码下方</a>';
                break;
            default :
                echo
                'Logo 上方 | <a href="index.php?act=mod_ads&amp;from=active&amp;up_2">用户菜单下方</a>
       | <a href="index.php?act=mod_ads&amp;from=active&amp;down_2">统计代码上方</a> | <a href="index.php?act=mod_ads&amp;from=active&amp;down_1">统计代码下方</a>';

        }
        echo '</div><div class="gmenu"><a href="index.php?act=mod_ads&amp;from=addlink">添加链接</a></div>';
        $total = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `to` = '0' AND `type` = ?", array ($sort))->fetchColumn();
        if ($total > 0) {
            $req = db_query("SELECT * FROM `cms_ads` WHERE `to` = '0' AND `type` = ? ORDER BY  `mesto` ASC LIMIT " . $start . "," . $kmess, array ($sort));
            $i = 0;
            while ($arr = $req->fetch()) {
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                $name = explode("|", $arr['name']);
                $count = count($name);
                $name = htmlentities($name[0], ENT_QUOTES, 'UTF-8');
                if (!empty ($arr['color']))
                    $name = '<span style="color:#' . $arr['color'] . '">' . $name . '</span>';
                if (!empty ($arr['font']))
                    $name = '<span style="' . $array [$arr['font']] . '">' . $name . '</span>';
                if ($count > 1)
                    $name = $name . '...';
                echo '<a href="index.php?act=mod_ads&amp;from=view&amp;id=' . $arr['id'] . '">' . $name . '</a>';
                echo ' <br /><small><a href="index.php?act=mod_ads&amp;from=edit&amp;id=' . $arr['id'] . '">编辑</a> | <a href="index.php?act=mod_ads&amp;from=del&amp;id=' . $arr['id'] . '">删除</a> | <a href="index.php?act=mod_ads&amp;from=to&amp;id=' . $arr['id'] .
                '">隐藏</a>';
                echo ' | <a href="index.php?act=mod_ads&amp;from=up&amp;id=' . $arr['id'] . '&amp;token=' . csrf_token() . '">上移</a> | <a href="index.php?act=mod_ads&amp;from=down&amp;id=' . $arr['id'] . '&amp;token=' . csrf_token() . '">下移</a></small>';
                echo '</div>';
                ++$i;
            }
        }
        else {
            echo '<div class="c">暂无链接。</div>';
        }

        echo '<div class="phdr">总计：' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=mod_ads&amp;from=active&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php" method="get"><input type="hidden" name="act" value="mod_ads"/><input type="hidden" name="from" value="active"/><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
        }
        echo '<p><a href="index.php?act=mod_ads&amp;">返回</a></p>';
        break;

    case 'noactive' :
        if (isset ($_GET['down_1']))
            $_SESSION['abs_link'] = 3;
        else
            if (isset ($_GET['down_2']))
                $_SESSION['abs_link'] = 2;
            else
                if (isset ($_GET['up_2']))
                    $_SESSION['abs_link'] = 1;
                else
                    if (isset ($_GET['up_1']))
                        $_SESSION['abs_link'] = 0;
                    echo '<div class="phdr"><b>已隐藏的链接</b></div><div class="bmenu">';
        $sort = !empty($_SESSION['abs_link']) ? intval($_SESSION['abs_link']) : 0;
        switch ($sort) {
            case '3' :
                echo '<a href="index.php?act=mod_ads&amp;from=noactive&amp;up_1">Logo 上方</a> | ';
                echo '<a href="index.php?act=mod_ads&amp;from=noactive&amp;up_2">用户菜单下方</a> | ';
                echo '<a href="index.php?act=mod_ads&amp;from=noactive&amp;down_2">统计代码上方</a> | 统计代码下方';
                break;
            case '2' :
                echo
                '<a href="index.php?act=mod_ads&amp;from=noactive&amp;up_1">Logo 上方</a> | <a href="index.php?act=mod_ads&amp;from=noactive&amp;up_2">用户菜单下方</a>
                | 统计代码上方 | <a href="index.php?act=mod_ads&amp;from=noactive&amp;down_1">统计代码下方</a>';
                break;
            case '1' :
                echo
                '<a href="index.php?act=mod_ads&amp;from=noactive&amp;up_1">Logo 上方</a> | 用户菜单下方
                | <a href="index.php?act=mod_ads&amp;from=noactive&amp;down_2">统计代码上方</a> | <a href="index.php?act=mod_ads&amp;from=noactive&amp;down_1">统计代码下方</a>';
                break;
            case '1' :
                echo
                '<a href="index.php?act=mod_ads&amp;from=noactive&amp;up_1">Logo 上方</a> | 用户菜单下方
       | <a href="index.php?act=mod_ads&amp;from=noactive&amp;down_2">统计代码上方</a> | <a href="index.php?act=mod_ads&amp;from=noactive&amp;down_1">统计代码下方</a>';
                break;
            default :
                echo
                'Logo 上方 | <a href="index.php?act=mod_ads&amp;from=noactive&amp;up_2">用户菜单下方</a>
       | <a href="index.php?act=mod_ads&amp;from=noactive&amp;down_2">统计代码上方</a> | <a href="index.php?act=mod_ads&amp;from=noactive&amp;down_1">统计代码下方</a>';

        }
        echo '</div><div class="gmenu"><a href="index.php?act=mod_ads&amp;from=addlink">添加链接</a></div>';
        $total = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `to` = '1' AND `type` = ?", array ($sort))->fetchColumn();
        if ($total > 0) {
            $req = db_query("SELECT * FROM `cms_ads` WHERE `to` = '1' AND `type` = ? ORDER BY  `mesto` ASC LIMIT " . $start . "," . $kmess, array ($sort));
            $i = 0;
            while ($arr = $req->fetch()) {
                echo ($i % 2) ? '<div class="list2">' : '<div class="list1">';
                $name = explode("|", $arr['name']);
                $count = count($name);
                $name = htmlentities($name[0], ENT_QUOTES, 'UTF-8');
                if (!empty ($arr['color']))
                    $name = '<span style="color:#' . $arr['color'] . '">' . $name . '</span>';
                if (!empty ($arr['font']))
                    $name = '<span style="' . $array [$arr['font']] . '">' . $name . '</span>';
                if ($count > 1)
                    $name = $name . '...';
                echo '<a href="index.php?act=mod_ads&amp;from=view&amp;id=' . $arr['id'] . '">' . $name . '</a>';
                echo ' <br /><small><a href="index.php?act=mod_ads&amp;from=edit&amp;id=' . $arr['id'] . '">编辑</a> | <a href="index.php?act=mod_ads&amp;from=del&amp;id=' . $arr['id'] . '">删除</a> | <a href="index.php?act=mod_ads&amp;from=recovery&amp;id=' . $arr['id'] .
                '">恢复</a>';
                echo ' | <a href="index.php?act=mod_ads&amp;from=up&amp;id=' . $arr['id'] . '&amp;token=' . csrf_token() . '">上移</a> | <a href="index.php?act=mod_ads&amp;from=down&amp;id=' . $arr['id'] . '&amp;token=' . csrf_token() . '">下移</a></small>';
                echo '</div>';
                ++$i;
            }
        }
        else {
            echo '<div class="c">暂无链接。</div>';
        }

        echo '<div class="phdr">总计：' . $total . '</div>';
        if ($total > $kmess) {
            echo '<p>' . pagenav('index.php?act=mod_ads&amp;from=noactive&amp;', $start, $total, $kmess) . '</p>';
            echo '<p><form action="index.php" method="get"><input type="hidden" name="act" value="mod_ads"/><input type="hidden" name="from" value="noactive"/><input type="text" name="page" size="2"/><input type="submit" value="跳转 &gt;&gt;"/></form></p>';
        }
        echo '<p><a href="index.php?act=mod_ads&amp;">返回</a></p>';
        break;

    case 'clean' :
        if (isset ($_POST['submit'])) {
            $cl = isset ($_POST['cl']) ? intval($_POST['cl']) : '';
            switch ($cl) {
                case '1' :
                    db_query("DELETE FROM `cms_ads` WHERE `to`='0'");
                    db_query("OPTIMIZE TABLE `cms_ads`");
                    header('location: index.php?act=mod_ads');
                    break;

                case '2' :
                    db_query("DELETE FROM `cms_ads`");
                    db_query("OPTIMIZE TABLE `cms_ads`");
                    header('location: index.php?act=mod_ads');
                    break;

                default :
                    db_query("DELETE FROM `cms_ads` WHERE `to`='1'");
                    db_query("OPTIMIZE TABLE `cms_ads`");
                    header('location: index.php?act=mod_ads');
            }
        }
        else {
            echo '<p><b>清空列表</b></p>';
            echo '<u>清空范围：</u>';
            echo '<form id="clean" method="post" action="index.php?act=mod_ads&amp;from=clean">';
            echo '<input type="radio" name="cl" value="0" checked="checked" />已隐藏的链接<br />';
            echo '<input type="radio" name="cl" value="1" />显示中的链接<br />';
            echo '<input type="radio" name="cl" value="2" />清空全部<br />';
            echo '<input type="submit" name="submit" value="清空" />';
            echo '</form>';
            echo '<p><a href="index.php?act=mod_ads">取消</a></p>';
        }
        break;

    default :
        echo '<div class="phdr"><a href="index.php"><b>管理面板</b></a> | 广告</div>';
        echo '<div class="gmenu"><a href="index.php?act=mod_ads&amp;from=addlink">添加链接</a></div>';
        $count = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `to` = '0'")->fetchColumn();
        echo '<div class="menu"><a href="index.php?act=mod_ads&amp;from=active">显示中的链接</a> (' . $count . ')</div>';
        $count = db_query("SELECT COUNT(*) FROM `cms_ads` WHERE `to` = '1'")->fetchColumn();
        echo '<div class="menu"><a href="index.php?act=mod_ads&amp;from=noactive">已隐藏的链接</a> (' . $count . ')</div>';
        echo '<div class="phdr"><a href="index.php?act=mod_ads&amp;from=clean">清空列表</a></div>';
        echo '<p><a href="index.php">管理面板</a></p>';
}

?>
