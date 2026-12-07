<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

require_once ("../incfiles/head.php");
include ("../pages/trans.$ras_pages");
echo '<br/><br/><a href="' . htmlspecialchars(getenv("HTTP_REFERER")) . '">Назад</a><br/>';

?>