<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
require_once 'includes/funciones.php';

$temaGet = filter_input(INPUT_GET, 'tema', FILTER_SANITIZE_SPECIAL_CHARS);
if ($temaGet === 'oscuro' || $temaGet === 'claro') {
    setcookie('tema_cine', $temaGet, time() + 3600, '/');
    $_COOKIE['tema_cine'] = $temaGet;
}

$mensajeOk = '';
$mensajeError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPeli = filter_input(INPUT_POST, 'id_peli', FILTER_SANITIZE_SPECIAL_CHARS);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if (!$idPeli || !isset($_SESSION['cartelera'][$idPeli])) {
            throw new Exception("Película no válida.");
        }
        if ($cantidad === false || $cantidad === null) {
            throw new Exception("Introduce un número válido de entradas.");
        }
        $disponibles = $_SESSION['cartelera'][$idPeli]['butacas'];
        agregarButacas($_SESSION['reserva'], $idPeli, $cantidad, $disponibles);
        $mensajeOk = "Entradas añadidas a tu reserva.";
    } catch (Exception $e) {
        $mensajeError = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';

$generoFiltro = filter_input(INPUT_GET, 'genero', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'Todos';
?>

<h2>Cartelera Disponible</h2>

<?php if ($mensajeOk): ?><div class="alerta-ok"><?= $mensajeOk ?></div><?php endif; ?>
<?php if ($mensajeError): ?><div class="alerta-error"><?= $mensajeError ?></div><?php endif; ?>

<form method="GET" action="cartelera.php" style="margin-bottom: 15px;">
    <label>Filtrar por género: </label>
    <select name="genero" onchange="this.form.submit()">
        <option value="Todos" <?= $generoFiltro === 'Todos' ? 'selected' : '' ?>>Todos</option>
        <option value="Ciencia Ficción" <?= $generoFiltro === 'Ciencia Ficción' ? 'selected' : '' ?>>Ciencia Ficción</option>
        <option value="Drama" <?= $generoFiltro === 'Drama' ? 'selected' : '' ?>>Drama</option>
        <option value="Animación" <?= $generoFiltro === 'Animación' ? 'selected' : '' ?>>Animación</option>
        <option value="Acción" <?= $generoFiltro === 'Acción' ? 'selected' : '' ?>>Acción</option>
    </select>
</form>

<div class="grid-peliculas">
<?php foreach ($_SESSION['cartelera'] as $id => $peli): ?>
    <?php if ($generoFiltro !== 'Todos' && $peli['genero'] !== $generoFiltro) continue; ?>
    <div class="tarjeta">
        <span class="badge"><?= htmlspecialchars($peli['genero']) ?></span>
        <h3><?= htmlspecialchars($peli['titulo']) ?></h3>
        <p>Entrada: <strong><?= number_format($peli['precio'], 2) ?> €</strong> (+ 1,50 € gestión)</p>
        <p>Butacas libres: <strong><?= $peli['butacas'] ?></strong></p>
        <form method="POST" action="cartelera.php">
            <input type="hidden" name="id_peli" value="<?= $id ?>">
            <input type="number" name="cantidad" value="1" min="1" max="<?= $peli['butacas'] ?>" style="width:65px;">
            <button type="submit" class="btn">Reservar</button>
        </form>
    </div>
<?php endforeach; ?>
</div>
</div>
</body>
</html>
