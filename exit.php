<?php

session_name("SESID");
session_start();
if (isset($_GET['token'], $_SESSION['token']) && is_string($_GET['token']) && hash_equals($_SESSION['token'], $_GET['token'])) {
    $cookie = array ('expires' => time() - 3600, 'path' => str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), 'samesite' => 'Lax', 'httponly' => true);
    setcookie('cuid', '', $cookie);
    setcookie('cups', '', $cookie);
    session_destroy();
}
header("Location: index.php");

?>