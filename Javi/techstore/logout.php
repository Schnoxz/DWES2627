<?php
error_reporting(E_ALL);

// Cierre de sesión completo: vaciar los datos, destruir la sesión en servidor
// y caducar la cookie del PHPSESSID, que si no se queda en el navegador.
session_start();

$_SESSION = array();
session_destroy();
setcookie(session_name(), '', time() - 1000, '/');

header('Location: index.php');
exit;
