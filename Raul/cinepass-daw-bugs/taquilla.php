<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header("Location: cartelera.php");
    exit;
}
require_once 'includes/cabecera.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPeli = filter_input(INPUT_POST, 'id_peli', FILTER_SANITIZE_SPECIAL_CHARS);
    $nuevasButacas = filter_input(INPUT_POST, 'butacas', FILTER_VALIDATE_INT);
    if ($idPeli && isset($_SESSION['cartelera'][$idPeli]) && $nuevasButacas !== false && $nuevasButacas >= 0) {
        $_SESSION['cartelera'][$idPeli]['butacas'] = $nuevasButacas;
        $msg = "Aforo actualizado correctamente.";
    }
}
?>

<h2>🛠️ Panel de Taquilla (Gestión de Butacas)</h2>
<?php if ($msg): ?><div class="alerta-ok"><?= $msg ?></div><?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Película</th>
            <th>Género</th>
            <th>Butacas Libres</th>
            <th>Actualizar Aforo</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($_SESSION['cartelera'] as $id => $peli): ?>
        <tr>
            <td><?= $id ?></td>
            <td><?= htmlspecialchars($peli['titulo']) ?></td>
            <td><?= htmlspecialchars($peli['genero']) ?></td>
            <td><?= $peli['butacas'] ?></td>
            <td>
                <form method="POST" action="taquilla.php" style="display:flex; gap:8px;">
                    <input type="hidden" name="id_peli" value="<?= $id ?>">
                    <input type="number" name="butacas" value="<?= $peli['butacas'] ?>" min="0" style="width:70px;">
                    <button type="submit" class="btn">Guardar</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
</body>
</html>
