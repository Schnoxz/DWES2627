<?php
session_start();
// BUG 8 (UT4): Cierre de sesión incompleto: falta session_destroy() y borrar la cookie PHPSESSID con setcookie()
$_SESSION = [];
header("Location: index.php");
exit;
