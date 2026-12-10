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

// Restringir el acceso exclusivamente al rol 'admin'.
if ($_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: catalogo.php');
    exit;
}

if (!isset($_SESSION['catalogo'])) {
    $_SESSION['catalogo'] = $catalogo_base;
}

$mensaje = '';
$error_msg = '';

// Procesar actualización de stock.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $nuevoStock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    try {
        if (!$idProducto || !isset($_SESSION['catalogo'][$idProducto])) {
            throw new Exception('Producto no válido.');
        }
        if ($nuevoStock === false || $nuevoStock === null) {
            throw new Exception('El stock debe ser un número entero.');
        }
        if ($nuevoStock < 0) {
            throw new Exception('El stock no puede ser negativo.');
        }

        $_SESSION['catalogo'][$idProducto]['stock'] = $nuevoStock;
        $mensaje = 'Stock actualizado correctamente.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo $mensaje; ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo $error_msg; ?></div><?php endif; ?>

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
            <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
                <tr>
                    <td><?php echo htmlspecialchars($id); ?></td>
                    <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                    <td><?php echo (int) $prod['stock']; ?></td>
                    <td>
                        <form method="POST" action="admin.php" style="margin:0;">
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                            <input type="number" name="stock" value="<?php echo (int) $prod['stock']; ?>" min="0" style="margin-bottom:0;">
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
