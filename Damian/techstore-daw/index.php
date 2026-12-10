<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';

$error = false;
$usuario_previo = $_COOKIE['ultimo_usuario'] ?? '';

// Solo se procesa el login si el formulario se ha enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Recoger los datos con filter_input (nunca $_POST directamente)
    $usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $clave   = filter_input(INPUT_POST, 'clave', FILTER_SANITIZE_SPECIAL_CHARS);

    // 2. Comprobar que el usuario existe y que la contraseña coincide
    if (isset($usuarios_base[$usuario]) && $usuarios_base[$usuario]['clave'] === $clave) {
        // 3. Login correcto: preparar la sesión
        $_SESSION['usuario']  = ['nombre' => $usuario, 'rol' => $usuarios_base[$usuario]['rol']];
        $_SESSION['catalogo'] = $catalogo_base;
        $_SESSION['carrito']  = [];
        $_SESSION['token']    = hash('sha256', bin2hex(random_bytes(32)));

        // Recordar el último usuario durante 7 días
        setcookie('ultimo_usuario', $usuario, time() + 7 * 24 * 60 * 60, '/');

        header('Location: catalogo.php');
        exit;
    } else {
        // 4. Login incorrecto
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="login-box">
    <h2>Acceso a TechStore DAW</h2>

    <?php if (filter_input(INPUT_GET, 'redirigido')): ?>
        <div class="alerta alerta-error">Haga login para continuar.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alerta alerta-error">Revise usuario y contraseña.</div>
    <?php endif; ?>

    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario_previo); ?>" required>

        <label for="clave">Contraseña</label>
        <input type="password" id="clave" name="clave" required>

        <button type="submit" class="btn btn-primary" style="width:100%">Entrar</button>
    </form>
</div>
</body>
</html>