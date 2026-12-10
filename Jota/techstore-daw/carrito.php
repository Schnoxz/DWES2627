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
$accion = filter_input(INPUT_POST, 'accion', FILTER_SANITIZE_SPECIAL_CHARS);

if ($accion === 'vaciar') {
    $_SESSION['carrito'] = [];
    $alerta = 'Carrito vaciado.';
} elseif ($accion === 'eliminar') {
    $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);

    if ($id_producto !== null && isset($_SESSION['carrito'][$id_producto])) {
        unset($_SESSION['carrito'][$id_producto]);
        $alerta = 'Producto eliminado del carrito.';
    }
} elseif ($accion === 'confirmar') {
    $token = filter_input(INPUT_POST, 'token', FILTER_SANITIZE_SPECIAL_CHARS);

    if (!$token || !isset($_SESSION['token']) || !hash_equals($_SESSION['token'], $token)) {
        $alerta = 'Token CSRF inválido o ausente';
        $tipo_alerta = 'alerta-error';
    } else {
        try {
            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                if (!isset($_SESSION['catalogo'][$id])) {
                    throw new Exception('Uno de los productos ya no está disponible.');
                }

                if ($cantidad > $_SESSION['catalogo'][$id]['stock']) {
                    throw new Exception('Stock insuficiente para ' . $_SESSION['catalogo'][$id]['nombre'] . '.');
                }
            }

            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                $_SESSION['catalogo'][$id]['stock'] -= $cantidad;
            }

            $_SESSION['carrito'] = [];
            $alerta = 'Pedido confirmado. Gracias por su compra.';
        } catch (Exception $e) {
            $alerta = $e->getMessage();
            $tipo_alerta = 'alerta-error';
        }
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Resumen del Carrito</h1>

    <?php if ($alerta): ?>
        <div class="alerta <?php echo $tipo_alerta; ?>"><?php echo $alerta; ?></div>
    <?php endif; ?>

    <form method="POST" action="carrito.php" style="margin-bottom: 1rem;">
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit" class="btn btn-danger">Vaciar carrito</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio Unit. (IVA)</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // TODO (UT3): Recorrer $_SESSION['carrito'] y mostrar las filas de productos.
            // Si está vacío, mostrar una fila indicando que no hay productos.
            if (empty($_SESSION['carrito'])) {
                echo '<tr><td colspan="4">No hay productos en el carrito.</td></tr>';
            } else {
                foreach ($_SESSION['carrito'] as $id => $cantidad) {
                    if (!isset($_SESSION['catalogo'][$id])) {
                        continue;
                    }

                    $producto = $_SESSION['catalogo'][$id];
                    $precio = calcularPrecioConIVA($producto['precio']);
                    $subtotal = $precio * $cantidad;
                    ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($producto['nombre']); ?>
                            <form method="POST" action="carrito.php" style="margin-top: 0.5rem;">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </td>
                        <td><?php echo number_format($precio, 2); ?> €</td>
                        <td><?php echo (int) $cantidad; ?></td>
                        <td><?php echo number_format($subtotal, 2); ?> €</td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>

    <!-- TODO (UT3): Mostrar el total calculado usando procesarTotalCarrito() -->
    <?php
    $total = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], function ($total) {
        return $total;
    });
    ?>
    <h3>Total Pedido: <?php echo number_format($total, 2); ?> €</h3>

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