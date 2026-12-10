<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Igual que en el catálogo: sin sesión no se imprime nada de la página.
if (!isset($_SESSION['usuario'])) {
  header('Location: index.php?redirigido=true');
  exit;
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $accion = filter_input(INPUT_POST, 'accion');

  if ($accion == 'vaciar') {
    $_SESSION['carrito'] = [];
    $alerta = 'Carrito vacío.';
  }

  if ($accion == 'eliminar') {
    $id = filter_input(INPUT_POST, 'id_producto');
    if (isset($_SESSION['carrito'][$id])) {
      // El unset borra solo esa línea y deja el resto del carrito intacto.
      unset($_SESSION['carrito'][$id]);
      $alerta = 'Producto eliminado del carrito.';
    }
  }

  if ($accion == 'confirmar') {
    $token = filter_input(INPUT_POST, 'token');

    // Si el campo se borra o se cambia a mano, $token llega vacío o distinto.
    if (!is_string($token) || !isset($_SESSION['token']) || !hash_equals($_SESSION['token'], $token)) {
      $alerta = 'Token CSRF inválido o ausente.';
      $tipo_alerta = 'alerta-error';
    } else {
      try {
        // Antes de tocar el stock se comprueba que el carrito sigue siendo
        // válido: el admin puede haber bajado las existencias mientras tanto.
        foreach ($_SESSION['carrito'] as $id => $cantidad) {
          if (!isset($_SESSION['catalogo'][$id])) {
            throw new Exception('Un producto del carrito ya no está disponible.');
          }

          if ($cantidad > $_SESSION['catalogo'][$id]['stock']) {
            throw new Exception(
              'No hay stock suficiente de ' . $_SESSION['catalogo'][$id]['nombre'] . '.'
            );
          }
        }

        // Solo si todas las líneas pasan la comprobación se descuenta el
        // stock, para no dejar existencias negativas.
        foreach ($_SESSION['carrito'] as $id => $cantidad) {
          $_SESSION['catalogo'][$id]['stock'] = $_SESSION['catalogo'][$id]['stock'] - $cantidad;
        }

        $_SESSION['carrito'] = [];
        $alerta = 'Pedido confirmado. Gracias por su compra.';
      } catch (Exception $e) {
        // El carrito se queda intacto para que el cliente pueda ajustarlo.
        $alerta = $e->getMessage();
        $tipo_alerta = 'alerta-error';
      }
    }
  }

  // Tras procesar el POST se recarga la página, para que un F5 no repita el pedido.
  $_SESSION['alerta'] = $alerta;
  $_SESSION['tipo_alerta'] = $tipo_alerta;
  header('Location: carrito.php');
  exit;
}

// Los mensajes se leen de sesión porque el POST anterior redirigió aquí.
if (isset($_SESSION['alerta'])) {
  $alerta = $_SESSION['alerta'];
  $tipo_alerta = $_SESSION['tipo_alerta'];
  unset($_SESSION['alerta'], $_SESSION['tipo_alerta']);
}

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
                <tr>
                    <td colspan="5">No hay productos en el carrito.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($_SESSION['carrito'] as $id => $cantidad): ?>
                    <?php
                    // Si el producto desapareciera del catálogo, se salta la fila
                    // en vez de provocar un aviso por una clave que no existe.
                    if (!isset($_SESSION['catalogo'][$id])) {
                      continue;
                    }

                    $producto = $_SESSION['catalogo'][$id];
                    $precio_con_iva = calcularPrecioConIVA($producto['precio']);
                    $subtotal = $precio_con_iva * $cantidad;
                    ?>
                    <tr>
                        <td><?php echo $producto['nombre']; ?></td>
                        <td><?php echo number_format($precio_con_iva, 2, ',', '.'); ?> €</td>
                        <td><?php echo $cantidad; ?></td>
                        <td><?php echo number_format($subtotal, 2, ',', '.'); ?> €</td>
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

    <?php
    // El callback no descuenta nada, solo devuelve el total tal cual. Está así
    // porque la función obligatoria pide recibir siempre una función.
    $total = procesarTotalCarrito($_SESSION['carrito'], $_SESSION['catalogo'], function ($total) {
      return $total;
    });
    ?>
    <h3>Total Pedido: <?php echo number_format($total, 2, ',', '.'); ?> €</h3>

    <?php if (!empty($_SESSION['carrito'])): ?>
    <form method="POST" action="carrito.php" style="margin-top: 1.5rem;">
        <input type="hidden" name="accion" value="confirmar">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

        <button type="submit" class="btn btn-primary">Confirmar y Pagar Pedido</button>
    </form>
    <?php endif; ?>

    <form method="POST" action="carrito.php" style="margin-top: .75rem;">
        <input type="hidden" name="accion" value="vaciar">
        <button type="submit" class="btn">Vaciar carrito</button>
    </form>
</div>
</body>
</html>
