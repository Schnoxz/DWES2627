<?php
$idioma = 'es';
if (isset($_COOKIE['idioma']) && ($_COOKIE['idioma'] == 'es' || $_COOKIE['idioma'] == 'en')) {
    $idioma = $_COOKIE['idioma'];
}

$tema = 'claro';
if (isset($_COOKIE['tema']) && ($_COOKIE['tema'] == 'claro' || $_COOKIE['tema'] == 'oscuro')) {
    $tema = $_COOKIE['tema'];
}

$visitas = 1;
if (isset($_COOKIE['visitas'])) {
    $visitas = (int) $_COOKIE['visitas'];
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
<body class="<?php echo $tema; ?>">
<header>
    <div>
        <strong>TechStore DAW</strong> | 
        <span><?php echo $t['bienvenida']; ?>: <strong><?php echo $_SESSION['usuario']['nombre'] ?? 'Invitado'; ?></strong></span>
        <span class="badge"><?php echo $_SESSION['usuario']['rol'] ?? ''; ?></span>
        <small>(<?php echo $t['visitas']; ?>: <?php echo $visitas; ?>)</small>
    </div>

    <nav>
        <a href="catalogo.php?lang=es">ES</a>
        <a href="catalogo.php?lang=en">EN</a>
        <a href="catalogo.php?tema=claro">Claro</a>
        <a href="catalogo.php?tema=oscuro">Oscuro</a>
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
