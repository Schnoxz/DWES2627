<?php
session_start();

// 1. Vaciar las variables de sesión.
$_SESSION = array();

// 2. Eliminar la cookie de sesión.
if (ini_get('session.use_cookies')) {
    setcookie(session_name(), '', time() - 1000, '/');
}

// 3. Destruir la sesión.
session_destroy();

// 4. Redirigir al login.
header('Location: index.php');
exit;
