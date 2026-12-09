<?php
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
$tema = $_COOKIE['tema_cine'] ?? 'claro';
$totalEntradas = array_sum($_SESSION['reserva'] ?? []);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CinePass DAW</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="<?= $tema === 'oscuro' ? 'tema-oscuro' : '' ?>">
<header>
    <div>
        <strong>🎬 CinePass DAW</strong> | Hola, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
        <span class="badge"><?= strtoupper($_SESSION['usuario']['rol']) ?></span>
    </div>
    <nav>
        <a href="cartelera.php">Cartelera</a>
        <a href="reserva.php">Mis Entradas (<?= $totalEntradas ?>)</a>
        <?php if ($_SESSION['usuario']['rol'] === 'admin'): ?>
            <a href="taquilla.php">Gestión Sala</a>
        <?php endif; ?>
        <a href="cartelera.php?tema=oscuro">🌙 Oscuro</a>
        <a href="cartelera.php?tema=claro">☀️ Claro</a>
        <a href="logout.php" style="color:#fca5a5;">Salir</a>
    </nav>
</header>
<div class="contenedor">
