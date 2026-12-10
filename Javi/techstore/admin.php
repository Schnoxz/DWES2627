<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Doble guardia: primero sesión y después rol. Un cliente que escriba la URL
// a mano acaba en el catálogo, no en el panel.
if (!isset($_SESSION['usuario'])) {
  header('Location: index.php?redirigido=true');
  exit;
}

if ($_SESSION['usuario']['rol'] !== 'admin') {
  header('Location: catalogo.php');
  exit;
}

$alerta = '';
$tipo_alerta = 'alerta-ok';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id_producto = filter_input(INPUT_POST, 'id_producto');
  $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

  try {
    if (!isset($_SESSION['catalogo'][$id_producto])) {
      throw new Exception('El producto no existe.');
    }

    if ($stock === false || $stock === null) {
      throw new Exception('El stock tiene que ser un número entero.');
    }

    if ($stock < 0) {
      throw new Exception('El stock no puede ser negativo.');
    }

    $_SESSION['catalogo'][$id_producto]['stock'] = $stock;
    $alerta = 'Stock actualizado.';
  } catch (Exception $e) {
    $alerta = $e->getMessage();
    $tipo_alerta = 'alerta-error';
  } finally {
    // Se guarde o falle el cambio, el aviso viaja en sesión y se recarga la
    // página para que un F5 no repita el POST.
    $_SESSION['alerta'] = $alerta;
    $_SESSION['tipo_alerta'] = $tipo_alerta;
    header('Location: admin.php');
    exit;
  }
}

if (isset($_SESSION['alerta'])) {
  $alerta = $_SESSION['alerta'];
  $tipo_alerta = $_SESSION['tipo_alerta'];
  unset($_SESSION['alerta'], $_SESSION['tipo_alerta']);
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <?php if ($alerta): ?>
        <div class="alerta <?php echo $tipo_alerta; ?>"><?php echo $alerta; ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Stock Actual</th>
                <th>Actualizar Stock</th>
            </tr>
        </thead>
        <tbody>
            <!-- Se recorre el catálogo de la sesión, el mismo que ve el cliente,
                 para que el cambio de stock se refleje en toda la tienda. -->
            <?php foreach ($_SESSION['catalogo'] as $id => $producto): ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $producto['nombre']; ?></td>
                    <td><?php echo $producto['categoria']; ?></td>
                    <td><?php echo $producto['stock']; ?></td>
                    <td>
                        <form method="POST" action="admin.php">
                            <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                            <input type="number" name="stock" value="<?php echo $producto['stock']; ?>" min="0" style="width: 80px;">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
