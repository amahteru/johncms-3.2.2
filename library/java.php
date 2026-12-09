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

function j2me_utf16($str, $le = false) {
    $str = preg_replace("/\r\n|\r|\n/", "\r\n", $str);
    return $le ? "\xFF\xFE" . mb_convert_encoding($str, 'UTF-16LE', 'UTF-8') : "\xFE\xFF" . mb_convert_encoding($str, 'UTF-16BE', 'UTF-8');
}

$id = intval(trim($_GET['id'] ?? ''));
if ($user_id && $user_ps) {
    $req = db_query("select `name`, `text` from `lib` where `id` = ? and `type` = 'bk' and `moder`='1' LIMIT 1", array ($id));
    if ($req->rowCount() == 0) {
        echo '<p>未找到文章</p>';
        require_once ("../incfiles/end.php");
        exit;
    }
    $res = $req->fetch();
    $jar = 'files/' . $id . '.jar';
    $jad = 'files/' . $id . '.jad';
    $midlet_name = trim(preg_replace('/[\s,:]+/u', ' ', mb_substr($res['name'], 0, 20)));
    if ($midlet_name === '')
        $midlet_name = '图书 ' . $id;
    $manifest = "Manifest-Version: 1.0\r\n"
        . "MIDlet-1: " . $midlet_name . ", , br.BookReader\r\n"
        . "MIDlet-Name: " . $midlet_name . "\r\n"
        . "MIDlet-Vendor: JohnCMS\r\n"
        . "MIDlet-Version: 1.5.3\r\n"
        . "MIDletX-No-Command: true\r\n"
        . "MIDletX-LG-Contents: true\r\n"
        . "MicroEdition-Configuration: CLDC-1.0\r\n"
        . "MicroEdition-Profile: MIDP-1.0\r\n";

    if (!is_file($jar)) {
        $tmp = $jar . '.' . bin2hex(random_bytes(6)) . '.tmp';
        $zip = new ZipArchive();
        $ok = $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true;
        if ($ok) {
            $zip->addFromString('META-INF/MANIFEST.MF', $manifest);
            foreach (glob('java/br/*.class') as $class)
                $zip->addFile($class, 'br/' . basename($class));
            foreach (array ('font.png', 'font-lscp.png', 'menu.txt') as $res_file)
                $zip->addFile('java/' . $res_file, $res_file);
            $zip->addFromString('props.ini', j2me_utf16("main.bgcolor=16777215\nmain.fgcolor=0\nJ/textfile.txt.label=" . str_replace(array ("\r", "\n"), ' ', $res['name'])));
            $zip->addFromString('textfile.txt', j2me_utf16("\n" . $res['name'] . "\n\n----------\n\n" . $res['text'] . "\n\n下载自 " . $home, true));
            $ok = $zip->close() && rename($tmp, $jar);
        }
        if (!$ok) {
            @unlink($tmp);
            echo '<p>创建 JAR 文件失败</p>';
            require_once ("../incfiles/end.php");
            exit;
        }
        if (is_file($jad))
            unlink($jad);
    }

    if (!is_file($jad))
        file_put_contents($jad, $manifest . "MIDlet-Jar-Size: " . filesize($jar) . "\r\nMIDlet-Jar-URL: " . $home . '/library/' . $jar . "\r\n", LOCK_EX);

    echo '您可以在本页下载包含所需文章的 Java（J2ME）电子书，适用于支持 Java 的功能机及安卓上的 J2ME 模拟器（如 J2ME Loader）。<br /><br />';
    echo '标题：' . htmlentities($res['name'], ENT_QUOTES, 'UTF-8') . '<br />';
    echo '下载：<a href="' . $jar . '">JAR</a> | <a href="' . $jad . '">JAD</a>';
    echo '<p><a href="index.php?id=' . $id . '">返回文章</a></p>';
}
else {
    echo '<p>注意！<br />仅限注册用户下载 Java 格式电子书。</p>';
    echo '<p><a href="index.php?id=' . $id . '">返回文章</a></p>';
}

?>