<?php
session_start();
$_SESSION = array();
session_destroy();
setcookie(session_name(), '', time() - 1000, '/');
header('Location: index.php');
exit;
