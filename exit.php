<?php

session_name("SESID");
session_start();
setcookie('cuid', '');
setcookie('cups', '');
session_destroy();
header("Location: index.php");

?>