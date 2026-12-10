<?php
// Preferencias guardadas en cookies, con valores por defecto seguros.
$idioma = $_COOKIE['idioma'] ?? 'es';
$idioma = in_array($idioma, ['es', 'en'], true) ? $idioma : 'es';

$tema = $_COOKIE['tema'] ?? 'claro';
$tema = in_array($tema, ['claro', 'oscuro'], true) ? $tema : 'claro';

// Contador de visitas persistente durante 7 días.
$visitas = isset($_COOKIE['visitas']) ? (int) $_COOKIE['visitas'] : 0;
$visitas++;
setcookie('visitas', (string) $visitas, time() + 7 * 86400, '/');
$_COOKIE['visitas'] = (string) $visitas;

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
        <span><?php echo $t['bienvenida']; ?>: <strong><?php echo htmlspecialchars($_SESSION['usuario']['nombre'] ?? 'Invitado'); ?></strong></span>
        <span class="badge"><?php echo htmlspecialchars($_SESSION['usuario']['rol'] ?? ''); ?></span>
        <small>(<?php echo $t['visitas']; ?>: <?php echo $visitas; ?>)</small>
    </div>

    <nav>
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
