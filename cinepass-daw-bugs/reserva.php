<?php
session_start();
require_once 'includes/funciones.php';
require_once 'includes/cabecera.php';

$mensajeOk = '';
$mensajeError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar_compra'])) {
    $tokenRecibido = filter_input(INPUT_POST, 'token', FILTER_SANITIZE_SPECIAL_CHARS);

    // BUG 5 (UT3 + UT4): Usa '=' de asignación en lugar de '===' de comparación. ¡Acepta cualquier token falso o vacío!
    if ($_SESSION['token'] = $tokenRecibido) {
        // BUG 6 (UT3): Recorre $peli por valor sin '&', por lo que $peli['butacas'] -= $cant no modifica $_SESSION['cartelera']
        foreach ($_SESSION['reserva'] as $idPeli => $cant) {
            if (isset($_SESSION['cartelera'][$idPeli])) {
                $peli = $_SESSION['cartelera'][$idPeli];
                $peli['butacas'] -= $cant;
            }
        }
        $_SESSION['reserva'] = [];
        $mensajeOk = "¡Compra confirmada! Tus entradas han sido emitidas.";
    } else {
        $mensajeError = "ERROR DE SEGURIDAD: Token CSRF inválido.";
    }
}

$callback = ($_SESSION['usuario']['rol'] === 'socio') ? 'descuentoSocio' : 'tarifaNormal';
$totalPagar = calcularTotalEntradas($_SESSION['reserva'], $_SESSION['cartelera'], $callback);
?>

<h2>🎟️ Resumen de tu Reserva</h2>

<?php if ($mensajeOk): ?><div class="alerta-ok"><?= $mensajeOk ?></div><?php endif; ?>
<?php if ($mensajeError): ?><div class="alerta-error"><?= $mensajeError ?></div><?php endif; ?>

<?php if (empty($_SESSION['reserva'])): ?>
    <p>No tienes entradas seleccionadas todavía. Ve a la <a href="cartelera.php">cartelera</a>.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Película</th>
                <th>Precio c/gastos</th>
                <th>Entradas</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($_SESSION['reserva'] as $idPeli => $cant): ?>
            <?php
                $peli = $_SESSION['cartelera'][$idPeli];
                $unit = calcularPrecioConGastos($peli['precio']);
            ?>
            <tr>
                <td><?= htmlspecialchars($peli['titulo']) ?></td>
                <td><?= number_format($unit, 2) ?> €</td>
                <td><?= $cant ?></td>
                <td><?= number_format($unit * $cant, 2) ?> €</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Total a pagar (<?= $_SESSION['usuario']['rol'] === 'socio' ? '15% Dto. Socio aplicado' : 'Tarifa estándar' ?>): <?= number_format($totalPagar, 2) ?> €</h3>

    <form method="POST" action="reserva.php">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <button type="submit" name="confirmar_compra" value="1" class="btn">Confirmar y Pagar Entradas</button>
    </form>
<?php endif; ?>
</div>
</body>
</html>
