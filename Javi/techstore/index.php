<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';

$error = false;

// La cookie guarda el último usuario que entró, para no escribir el nombre
// cada vez. Si no existe se deja la cadena vacía y el input sale en blanco.
$usuario_previo = isset($_COOKIE['ultimo_usuario']) ? $_COOKIE['ultimo_usuario'] : '';

// El login se procesa en este mismo archivo, como pide el enunciado.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // filter_input devuelve false si el campo no llega, así que no se lee $_POST.
  $usuario = filter_input(INPUT_POST, 'usuario');
  $clave = filter_input(INPUT_POST, 'clave');

  if (isset($usuarios_base[$usuario]) && $usuarios_base[$usuario]['clave'] === $clave) {
    // En sesión se guardan solo los datos que se pintan, nunca la contraseña.
    $_SESSION['usuario'] = [
      'login' => $usuario,
      'nombre' => $usuarios_base[$usuario]['nombre'],
      'rol' => $usuarios_base[$usuario]['rol']
    ];

    // Se copia el catálogo a la sesión para que el admin pueda cambiar el
    // stock sin tocar el original de datos.php.
    $_SESSION['catalogo'] = $catalogo_base;
    $_SESSION['carrito'] = [];

    // El token se genera al entrar y se queda en sesión hasta el logout.
    $_SESSION['token'] = hash('sha256', $usuario . session_id());

    setcookie('ultimo_usuario', $usuario, time() + 60 * 60 * 24 * 7, '/');

    header('Location: catalogo.php');
    exit;
  }

  $error = true;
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
