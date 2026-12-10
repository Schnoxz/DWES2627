<?php
// 1. Abrir la sesión actual para poder cerrarla
session_start();

// 2. Vaciar todas las variables de sesión
$_SESSION = array();

// 3. Destruir la sesión (borra el fichero sess_* de xampp/tmp)
session_destroy();

// 4. Caducar la cookie de sesión (PHPSESSID) poniéndole una fecha pasada
setcookie(session_name(), '', time() - 1000, '/');

// 5. Volver al login
header('Location: index.php');
exit;