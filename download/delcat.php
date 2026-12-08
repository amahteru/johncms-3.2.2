<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

if (($rights == 4 || $rights >= 6) && !empty ($_GET['cat']) && csrf_check()) {
    $cat = $_GET['cat'];
    $delcat = db_query("select * from `download` where type = 'cat' and refid = ?", array ($cat));
    $delcat1 = $delcat->rowCount();
    if ($delcat1 == 0) {
        provcat($cat);
        $cat1 = db_query("select * from `download` where type = 'cat' and id = ?", array ($cat));
        $adrdir = $cat1->fetch();
        deletcat("$adrdir[adres]/$adrdir[name]");
        echo "目录已删除<br/>";
    }
}

?>