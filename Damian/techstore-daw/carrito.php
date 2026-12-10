<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Sin sesión no se entra
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

// ---------- ACCIONES DEL CARRITO ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $accion = filter_input(INPUT_POST, 'accion');

    if ($accion === 'vaciar') {
        // Vaciar todo el carrito
        $_SESSION['carrito'] = [];
        $alerta = "Carrito vaciado.";

    } elseif ($accion === 'eliminar') {
        // Quitar una sola línea del carrito
        $id = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
        unset($_SESSION['carrito'][$id]);
        $alerta = "Producto eliminado del carrito.";

    } elseif ($accion === 'confirmar') {
        // Confirmar el pedido: primero se comprueba el token CSRF
        $token = filter_input(INPUT_POST, 'token');

        if (!$token || !hash_equals($_SESSION['token'], $token)) {
            $alerta = "Token CSRF inválido o ausente";
            $tipo_alerta = 'alerta-error';
        } elseif (empty($_SESSION['carrito'])) {
            $alerta = "El carrito está vacío.";
            $tipo_alerta = 'alerta-error';
        } else {
            // Token correcto: se descuenta el stock de cada producto comprado
            foreach ($_SESSION['carrito'] as $id => $cantidad) {
                $_SESSION['catalogo'][$id]['stock'] -= $cantidad;
            }
            $_SESSION['carrito'] = [];
            $alerta = "Pedido confirmado. ¡Gracias por tu compra!";
        }
    }
}

// Total del carrito. El callback aplica un 5 % de descuento si el total llega a 500 €
$total = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], function ($t) {
    if ($t >= 500) {
        return $t * 0.95;
    }
    return $t;
});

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
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($_SESSION['carrito'])): ?>
                <tr><td colspan="5">No hay productos en el carrito.</td></tr>
            <?php else: ?>
                <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>
                    <?php
                    $prod   = $_SESSION['catalogo'][$id];
                    $precio = calcularPrecioConIVA($prod['precio']);
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                        <td><?php echo number_format($precio, 2); ?> €</td>
                        <td><?php echo $cantidad; ?></td>
                        <td><?php echo number_format($precio * $cantidad, 2); ?> €</td>
                        <td>
                            <form method="POST" action="carrito.php">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                                <button type="submit" class="btn btn-danger">Quitar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>Total Pedido: <?php echo number_format($total, 2); ?> €</h3>
    <p><small>5 % de descuento aplicado automáticamente en pedidos de 500 € o más.</small></p>

    <!-- Vaciar el carrito -->
    <form method="POST" action="carrito.php" style="margin-top: 1rem;">
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit" class="btn btn-danger">Vaciar carrito</button>
    </form>

    <!-- Formulario protegido con Token CSRF -->
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
</div>
</body>
</html>