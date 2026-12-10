<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

// TODO (UT3/UT4): Procesar acciones POST:
// 1. Vaciar carrito o eliminar línea
// 2. Confirmar pedido:
//    - Validar token CSRF recibido por POST frente a $_SESSION['token'].
//    - Si no existe o no coincide, mostrar error de seguridad ("Token CSRF inválido o ausente").
//    - Si coincide, descontar el stock en $_SESSION['catalogo'], vaciar $_SESSION['carrito'] y confirmar pedido.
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
        $token = filter_input(INPUT_POST, 'token');

        if (!isset($_SESSION['token']) || !is_string($token) || $token === '' || !hash_equals($_SESSION['token'], $token)) {
            $alerta = 'Token CSRF inválido o ausente';
            $tipo_alerta = 'alerta-error';
        } else {
            $stock_suficiente = true;
            foreach ($_SESSION['carrito'] as $id_producto => $cantidad) {
                if (!isset($_SESSION['catalogo'][$id_producto]) || (int) $_SESSION['catalogo'][$id_producto]['stock'] < (int) $cantidad) {
                    $stock_suficiente = false;
                    break;
                }
            }

            if ($stock_suficiente) {
                foreach ($_SESSION['carrito'] as $id_producto => $cantidad) {
                    $_SESSION['catalogo'][$id_producto]['stock'] -= (int) $cantidad;
                }
                $_SESSION['carrito'] = [];
                $alerta = 'Pedido confirmado correctamente.';
            } else {
                $alerta = 'No hay stock suficiente para completar el pedido.';
                $tipo_alerta = 'alerta-error';
            }
        }
    }
}

$total = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], function ($subtotal) {
    return $subtotal;
});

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
            <?php
            // TODO (UT3): Recorrer $_SESSION['carrito'] y mostrar las filas de productos.
            // Si está vacío, mostrar una fila indicando que no hay productos.
            if (empty($_SESSION['carrito'])): ?>
                <tr>
                    <td colspan="5">No hay productos en el carrito.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($_SESSION['carrito'] as $id_producto => $cantidad): ?>
                    <?php
                    if (!isset($_SESSION['catalogo'][$id_producto])) {
                        continue;
                    }
                    $prod = $_SESSION['catalogo'][$id_producto];
                    $precio_iva = calcularPrecioConIVA((float) $prod['precio']);
                    $subtotal = $precio_iva * (int) $cantidad;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                        <td><?php echo number_format($precio_iva, 2, ',', '.'); ?> €</td>
                        <td><?php echo (int) $cantidad; ?></td>
                        <td><?php echo number_format($subtotal, 2, ',', '.'); ?> €</td>
                        <td>
                            <form method="POST" action="carrito.php">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id_producto); ?>">
                                <button type="submit" class="btn btn-danger">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- TODO (UT3): Mostrar el total calculado usando procesarTotalCarrito() -->
    <h3>Total Pedido: <?php echo number_format($total, 2, ',', '.'); ?> €</h3>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
            <input type="hidden" name="accion" value="vaciar">
            <button type="submit" class="btn btn-danger">Vaciar carrito</button>
        </form>
    <?php endif; ?>

    <!-- Formulario protegido con Token CSRF (UT4) -->
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <!-- TODO (UT4): Inyectar aquí el campo hidden 'token' con el valor de $_SESSION['token'] -->
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($_SESSION['token'] ?? ''); ?>">
        
        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
</div>
</body>
</html>
