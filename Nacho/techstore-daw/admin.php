<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Proteger la página: sesión activa y rol de administrador.
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

if (($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
    header('Location: catalogo.php');
    exit;
}

if (!isset($_SESSION['catalogo']) || !is_array($_SESSION['catalogo'])) {
    $_SESSION['catalogo'] = $catalogo_base;
}

$mensaje = '';
$error_msg = '';

// Actualizar el stock de un producto.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = filter_input(INPUT_POST, 'id_producto');
    $nuevo_stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    try {
        if (!is_string($id_producto) || !isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception('Producto no válido.');
        }

        if ($nuevo_stock === false || $nuevo_stock === null || $nuevo_stock < 0) {
            throw new Exception('El stock debe ser un número entero mayor o igual que cero.');
        }

        $_SESSION['catalogo'][$id_producto]['stock'] = $nuevo_stock;
        $mensaje = 'Stock actualizado correctamente.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo htmlspecialchars($mensaje); ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo htmlspecialchars($error_msg); ?></div><?php endif; ?>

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
                        <form method="POST" action="admin.php" style="display:flex; gap:0.5rem; align-items:center;">
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                            <input type="number" name="stock" value="<?php echo (int) $prod['stock']; ?>" min="0" style="margin:0;">
                            <button type="submit" class="btn btn-primary" style="white-space:nowrap;">Actualizar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
