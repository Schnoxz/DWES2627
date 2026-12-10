<?php
session_start();
require_once 'includes/datos.php';

if (isset($_SESSION['usuario'])) {
    header("Location: cartelera.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $pass = filter_input(INPUT_POST, 'clave', FILTER_SANITIZE_SPECIAL_CHARS);

    if ($user && isset($usuarios_cine[$user]) && $usuarios_cine[$user]['clave'] === $pass) {
        $_SESSION['usuario'] = [
            'login'  => $user,
            'nombre' => $usuarios_cine[$user]['nombre'],
            'rol'    => $usuarios_cine[$user]['rol']
        ];
        $_SESSION['cartelera'] = $cartelera_base;
        $_SESSION['reserva'] = [];
        $_SESSION['token'] = hash('sha256', time() . session_id());

        // BUG 1 (UT4): Falta el cuarto parámetro '/' en setcookie(), restringiendo la cookie solo a la ruta actual
        setcookie('ultimo_espectador', $user, time() + 86400);

        header("Location: cartelera.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
$ultimo = $_COOKIE['ultimo_espectador'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CinePass DAW - Acceso</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<div class="contenedor" style="max-width: 420px; margin-top: 60px;">
    <h2>🎬 CinePass DAW</h2>
    <p>Inicia sesión para reservar tus entradas</p>
    <?php if ($error): ?>
        <div class="alerta-error"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" action="index.php">
        <p><label>Usuario:</label><br>
        <input type="text" name="usuario" value="<?= htmlspecialchars($ultimo) ?>" required style="width:100%"></p>
        <p><label>Contraseña:</label><br>
        <input type="password" name="clave" required style="width:100%"></p>
        <button type="submit" class="btn" style="width:100%">Entrar al Cine</button>
    </form>
    <p style="font-size:0.85em; color:#64748b; margin-top:15px;">
        Cuentas de prueba (clave <b>1234</b>): <code>taquilla</code> (admin), <code>socio1</code> (socio), <code>invitado</code> (normal).
    </p>
</div>
</body>
</html>
