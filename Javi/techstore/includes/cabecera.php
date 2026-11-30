<?php
// Idioma: solo se aceptan los dos que existen en $textos, cualquier otra
// cookie manipulada cae en español.
$idioma = 'es';
if (isset($_COOKIE['idioma']) && isset($textos[$_COOKIE['idioma']])) {
  $idioma = $_COOKIE['idioma'];
}

// Tema: igual que el idioma, si llega un valor raro se queda el claro.
$tema = 'claro';
if (isset($_COOKIE['tema']) && ($_COOKIE['tema'] == 'claro' || $_COOKIE['tema'] == 'oscuro')) {
  $tema = $_COOKIE['tema'];
}

// El contador de visitas llega como texto en la cookie, por eso el casting.
// Se guarda ya sumado para que la siguiente página pinte el número nuevo.
$visitas = isset($_COOKIE['visitas']) ? (int) $_COOKIE['visitas'] : 0;
$visitas = $visitas + 1;
setcookie('visitas', $visitas, time() + 60 * 60 * 24 * 7, '/');

$t = $textos[$idioma];
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title>TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?php echo $tema; ?>">
<header>
    <div>
        <strong>TechStore DAW</strong> | 
        <span><?php echo $t['bienvenida']; ?>: <strong><?php echo $_SESSION['usuario']['nombre'] ?? 'Invitado'; ?></strong></span>
        <span class="badge"><?php echo $_SESSION['usuario']['rol'] ?? ''; ?></span>
        <small>(<?php echo $t['visitas']; ?>: <?php echo $visitas; ?>)</small>
    </div>

    <nav>
        <!-- Los parámetros los recoge catalogo.php y los convierte en cookies. -->
        <a href="catalogo.php?lang=es">ES</a>
        <a href="catalogo.php?lang=en">EN</a>
        <a href="catalogo.php?tema=claro">☀️</a>
        <a href="catalogo.php?tema=oscuro">🌙</a>
        <a href="catalogo.php?reset_cookies=1">Reset Cookies</a>
        |
        <a href="catalogo.php"><?php echo $t['catalogo']; ?></a>
        <a href="carrito.php"><?php echo $t['carrito']; ?> (<?php echo isset($_SESSION['carrito']) ? array_sum($_SESSION['carrito']) : 0; ?>)</a>

        <?php if (isset($_SESSION['usuario']) && $_SESSION['usuario']['rol'] === 'admin'): ?>
            <a href="admin.php"><?php echo $t['admin']; ?></a>
        <?php endif; ?>

        <a href="logout.php" class="btn-danger"><?php echo $t['salir']; ?></a>
    </nav>
</header>
