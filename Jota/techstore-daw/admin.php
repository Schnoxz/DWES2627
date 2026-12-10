<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa Y comprobar que $_SESSION['usuario']['rol'] === 'admin'.
// Si es 'cliente', redirigir a catalogo.php
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

if ($_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: catalogo.php');
    exit;
}

// TODO (UT3/UT4): Procesar formulario POST para actualizar el stock de un producto en $_SESSION['catalogo']
// Validar con filter_input y lanzar/capturar excepción si el stock es negativo.
$mensaje_admin = '';
$error_admin = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

    try {
        if ($id_producto === null || !isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception('Producto no encontrado.');
        }

        if ($stock === false || $stock === null || $stock < 0) {
            throw new Exception('El stock no puede ser negativo.');
        }

        $_SESSION['catalogo'][$id_producto]['stock'] = $stock;
        $mensaje_admin = 'Stock actualizado correctamente.';
    } catch (Exception $e) {
        $error_admin = $e->getMessage();
    }
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Panel de Administración - Gestión de Stock</h1>

    <?php if ($mensaje_admin): ?><div class="alerta alerta-ok"><?php echo $mensaje_admin; ?></div><?php endif; ?>
    <?php if ($error_admin): ?><div class="alerta alerta-error"><?php echo $error_admin; ?></div><?php endif; ?>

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
            <?php
            // TODO (UT3): Recorrer $_SESSION['catalogo'] y mostrar formulario por fila para modificar el stock
            foreach ($_SESSION['catalogo'] as $id => $prod):
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($id); ?></td>
                    <td><?php echo htmlspecialchars($prod['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($prod['categoria']); ?></td>
                    <td><?php echo (int) $prod['stock']; ?></td>
                    <td>
                        <form method="POST" action="admin.php" style="margin: 0;">
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                            <input type="number" name="stock" value="<?php echo (int) $prod['stock']; ?>" min="0" style="width: 90px;">
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </form>
                    </td>
                </tr>
                <?php
            endforeach;
            ?>
        </tbody>
    </table>
</div>
</body>
</html>