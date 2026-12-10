<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Verificar sesión activa.
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

// Procesar acciones POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = filter_input(INPUT_POST, 'accion');

    if ($accion === 'vaciar') {
        $_SESSION['carrito'] = [];
        $alerta = 'Carrito vaciado correctamente.';
    } elseif ($accion === 'eliminar') {
        $idEliminar = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
        if ($idEliminar && isset($_SESSION['carrito'][$idEliminar])) {
            unset($_SESSION['carrito'][$idEliminar]);
            $alerta = 'Producto eliminado del carrito.';
        }
    } elseif ($accion === 'confirmar') {
        $tokenRecibido = filter_input(INPUT_POST, 'token');
        $tokenSesion = $_SESSION['token'] ?? '';

        if (!$tokenRecibido || !$tokenSesion || !hash_equals($tokenSesion, $tokenRecibido)) {
            $alerta = 'Token CSRF inválido o ausente.';
            $tipo_alerta = 'alerta-error';
        } else {
            // Descontar el stock en $_SESSION['catalogo'].
            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                if (isset($_SESSION['catalogo'][$id])) {
                    $nuevoStock = (int) $_SESSION['catalogo'][$id]['stock'] - (int) $cantidad;
                    $_SESSION['catalogo'][$id]['stock'] = max(0, $nuevoStock);
                }
            }
            $_SESSION['carrito'] = [];
            $alerta = 'Pedido confirmado. ¡Gracias por su compra!';
        }
    }
}

// Callback de descuento: 10% para pedidos superiores a 500 €.
$descuento = function ($total) {
    return $total > 500 ? $total * 0.90 : $total;
};
$total = procesarTotalCarrito($_SESSION['carrito'] ?? [], $_SESSION['catalogo'] ?? [], $descuento);

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Resumen del Carrito</h1>

    <?php if ($alerta): ?>
        <div class="alerta <?php echo $tipo_alerta; ?>"><?php echo $alerta; ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio Unit. (IVA)</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($_SESSION['carrito'])): ?>
                <tr>
                    <td colspan="5">No hay productos en el carrito.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>
                    <?php if (!isset($_SESSION['catalogo'][$id])) continue; ?>
                    <?php
                    $prod = $_SESSION['catalogo'][$id];
                    $precioIVA = calcularPrecioConIVA($prod['precio']);
                    $subtotal = $precioIVA * (int) $cantidad;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                        <td><?php echo number_format($precioIVA, 2, '.', ''); ?> €</td>
                        <td><?php echo (int) $cantidad; ?></td>
                        <td><?php echo number_format($subtotal, 2, '.', ''); ?> €</td>
                        <td>
                            <form method="POST" action="carrito.php" style="margin:0;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                                <button type="submit" class="btn btn-danger">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>Total Pedido: <?php echo number_format($total, 2, '.', ''); ?> €</h3>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <form method="POST" action="carrito.php" style="margin-top: 1rem;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit" class="btn">Vaciar carrito</button>
        </form>
    <?php endif; ?>

    <!-- Formulario protegido con Token CSRF (UT4) -->
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token'] ?? ''); ?>">

        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
</div>
</body>
</html>
