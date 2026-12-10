<?php
// Leer las cookies; si no existen se usan los valores por defecto
$idioma  = $_COOKIE['idioma'] ?? 'es';
$tema    = $_COOKIE['tema'] ?? 'claro';
$visitas = (int) ($_COOKIE['visitas'] ?? 1);

// Si la cookie trae un idioma que no existe en $textos, se usa español
if (!isset($textos[$idioma])) {
    $idioma = 'es';
}
$t = $textos[$idioma];
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title>TechStore DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?php echo htmlspecialchars($tema); ?>">
<header>
    <div>
        <strong>TechStore DAW</strong> |
        <span><?php echo $t['bienvenida']; ?>: <strong><?php echo $_SESSION['usuario']['nombre'] ?? 'Invitado'; ?></strong></span>
        <span class="badge"><?php echo $_SESSION['usuario']['rol'] ?? ''; ?></span>
        <small>(<?php echo $t['visitas']; ?>: <?php echo $visitas; ?>)</small>
    </div>

    <nav>
        <!-- Enlaces que cambian las cookies (se procesan en catalogo.php) -->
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
