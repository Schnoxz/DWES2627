<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_SPECIAL_CHARS);

    if ($accion == 'vaciar') {
        $_SESSION['carrito'] = [];
        $alerta = 'Carrito vaciado correctamente.';
        $tipo_alerta = 'alerta-ok';
    } elseif ($accion == 'eliminar') {
        $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
        if ($id_producto && isset($_SESSION['carrito'][$id_producto])) {
            unset($_SESSION['carrito'][$id_producto]);
            $alerta = 'Producto eliminado del carrito.';
            $tipo_alerta = 'alerta-ok';
        }
    } elseif ($accion == 'confirmar') {
        $token_recibido = filter_input(INPUT_POST, 'token', FILTER_SANITIZE_SPECIAL_CHARS);
        $token_sesion = isset($_SESSION['token']) ? $_SESSION['token'] : '';

        if (!$token_recibido || !$token_sesion || $token_recibido !== $token_sesion) {
            $alerta = 'Token CSRF inválido o ausente. Pedido cancelado por seguridad.';
            $tipo_alerta = 'alerta-error';
        } else {
            if (empty($_SESSION['carrito'])) {
                $alerta = 'El carrito está vacío.';
                $tipo_alerta = 'alerta-error';
            } else {
                foreach ($_SESSION['carrito'] as $id => $cantidad) {
                    if (isset($_SESSION['catalogo'][$id])) {
                        $_SESSION['catalogo'][$id]['stock'] = $_SESSION['catalogo'][$id]['stock'] - $cantidad;
                        if ($_SESSION['catalogo'][$id]['stock'] < 0) {
                            $_SESSION['catalogo'][$id]['stock'] = 0;
                        }
                    }
                }
                $_SESSION['carrito'] = [];
                $alerta = 'Pedido confirmado correctamente. Se ha descontado el stock.';
                $tipo_alerta = 'alerta-ok';
            }
        }
    }
}

require_once 'includes/cabecera.php';

$sinDescuento = function($total) {
    return $total;
};
$totalPedido = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], $sinDescuento);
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
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($_SESSION['carrito'])): ?>
                <tr>
                    <td colspan="5">No hay productos en el carrito.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>
                    <?php if (isset($_SESSION['catalogo'][$id])): ?>
                        <?php
                        $producto = $_SESSION['catalogo'][$id];
                        $precioIva = calcularPrecioConIVA($producto['precio']);
                        $subtotal = $precioIva * $cantidad;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo number_format($precioIva, 2); ?> €</td>
                            <td><?php echo (int) $cantidad; ?></td>
                            <td><?php echo number_format($subtotal, 2); ?> €</td>
                            <td>
                                <form method="POST" action="carrito.php" style="margin:0;">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>Total Pedido: <?php echo number_format($totalPedido, 2); ?> €</h3>

    <form method="POST" action="carrito.php" style="margin-top: 1.5rem; display:inline-block;">
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit" class="btn btn-danger">Vaciar carrito</button>
    </form>

    <form method="POST" action="carrito.php" style="margin-top: 1.5rem; display:inline-block;">
        <input type="hidden" name="accion" value="confirmar">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token'] ?? ''); ?>">
        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
</div>
</body>
</html>
