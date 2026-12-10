<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Proteger la página: sin sesión no se muestra el carrito.
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

if (!isset($_SESSION['catalogo']) || !is_array($_SESSION['catalogo'])) {
    $_SESSION['catalogo'] = $catalogo_base;
}

if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = filter_input(INPUT_POST, 'accion');

    if ($accion === 'vaciar') {
        $_SESSION['carrito'] = [];
        $alerta = 'Carrito vaciado correctamente.';
    } elseif ($accion === 'eliminar') {
        $id_producto = filter_input(INPUT_POST, 'id_producto');
        if (is_string($id_producto) && isset($_SESSION['carrito'][$id_producto])) {
            unset($_SESSION['carrito'][$id_producto]);
            $alerta = 'Producto eliminado del carrito.';
        }
    } elseif ($accion === 'confirmar') {
        $token_recibido = filter_input(INPUT_POST, 'token');
        $token_sesion = $_SESSION['token'] ?? '';

        if (
            !is_string($token_recibido) || $token_recibido === '' ||
            $token_sesion === '' || !hash_equals($token_sesion, $token_recibido)
        ) {
            $alerta = 'Token CSRF inválido o ausente. No se ha procesado el pedido.';
            $tipo_alerta = 'alerta-error';
        } elseif (empty($_SESSION['carrito'])) {
            $alerta = 'El carrito está vacío.';
            $tipo_alerta = 'alerta-error';
        } else {
            $stock_ok = true;

            foreach ($_SESSION['carrito'] as $id_producto => $cantidad) {
                if (
                    !isset($_SESSION['catalogo'][$id_producto]) ||
                    (int) $cantidad > (int) $_SESSION['catalogo'][$id_producto]['stock']
                ) {
                    $stock_ok = false;
                    break;
                }
            }

            if (!$stock_ok) {
                $alerta = 'No hay stock suficiente para completar el pedido.';
                $tipo_alerta = 'alerta-error';
            } else {
                foreach ($_SESSION['carrito'] as $id_producto => $cantidad) {
                    $_SESSION['catalogo'][$id_producto]['stock'] -= (int) $cantidad;
                }

                $_SESSION['carrito'] = [];
                $alerta = 'Pedido confirmado y pagado correctamente.';
            }
        }
    }
}

// Callback sin descuento: demuestra el uso de funciones como argumento.
$callback_descuento = function ($total) {
    return $total;
};

$total_pedido = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], $callback_descuento);

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Resumen del Carrito</h1>

    <?php if ($alerta): ?>
        <div class="alerta <?php echo $tipo_alerta; ?>"><?php echo htmlspecialchars($alerta); ?></div>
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
                <?php foreach ($_SESSION['carrito'] as $id_producto => $cantidad): ?>
                    <?php if (!isset($_SESSION['catalogo'][$id_producto])) continue; ?>
                    <?php
                    $producto = $_SESSION['catalogo'][$id_producto];
                    $precio_iva = calcularPrecioConIVA($producto['precio']);
                    $subtotal = $precio_iva * (int) $cantidad;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        <td><?php echo number_format($precio_iva, 2, ',', '.'); ?> €</td>
                        <td><?php echo (int) $cantidad; ?></td>
                        <td><?php echo number_format($subtotal, 2, ',', '.'); ?> €</td>
                        <td>
                            <form method="POST" action="carrito.php">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id_producto); ?>">
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>Total Pedido: <?php echo number_format($total_pedido, 2, ',', '.'); ?> €</h3>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <form method="POST" action="carrito.php" style="margin-top: 1rem;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit" class="btn btn-danger">Vaciar carrito</button>
        </form>
    <?php endif; ?>

    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token'] ?? ''); ?>">
        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
</div>
</body>
</html>
