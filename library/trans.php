<?php

defined('_IN_JOHNCMS') or die('Error: restricted access');

include ("../pages/trans.$ras_pages");
echo '<br/><br/><a href="' . htmlspecialchars(getenv("HTTP_REFERER")) . '">Назад</a><br/>';

?>