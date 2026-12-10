<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// TODO (UT4): Verificar sesión activa; si no existe, redirigir a index.php?redirigido=true
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

// TODO (UT4): Gestionar parámetros GET para cambiar cookies ('lang', 'tema', 'reset_cookies')
// y actualizar el contador de visitas mediante setcookie()
$lang = filter_input(INPUT_GET, 'lang');
if ($lang !== null && in_array($lang, ['es', 'en'], true)) {
    setcookie('idioma', $lang, time() + 7 * 24 * 60 * 60, '/');
    $_COOKIE['idioma'] = $lang;
}

$tema = filter_input(INPUT_GET, 'tema');
if ($tema !== null && in_array($tema, ['claro', 'oscuro'], true)) {
    setcookie('tema', $tema, time() + 7 * 24 * 60 * 60, '/');
    $_COOKIE['tema'] = $tema;
}

if (filter_input(INPUT_GET, 'reset_cookies') === '1') {
    setcookie('idioma', '', time() - 1000, '/');
    setcookie('tema', '', time() - 1000, '/');
    setcookie('visitas', '', time() - 1000, '/');
    unset($_COOKIE['idioma'], $_COOKIE['tema'], $_COOKIE['visitas']);
}

$visitas = (int) ($_COOKIE['visitas'] ?? 0) + 1;
setcookie('visitas', (string) $visitas, time() + 7 * 24 * 60 * 60, '/');
$_COOKIE['visitas'] = (string) $visitas;

$mensaje = '';
$error_msg = '';

// TODO (UT3/UT4): Si llega petición POST para añadir al carrito:
// Filtrar 'id_producto' y 'cantidad' con filter_input().
// Usar bloque try / catch / finally llamando a actualizarCarrito() y capturando Exception en $error_msg.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = filter_input(INPUT_POST, 'id_producto');
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if (!is_string($id_producto) || !isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception('El producto seleccionado no es válido.');
        }

        $stock_max = (int) $_SESSION['catalogo'][$id_producto]['stock'];
        actualizarCarrito($_SESSION['carrito'], $id_producto, $cantidad, $stock_max);
        $mensaje = 'Producto añadido al carrito correctamente.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // No se requieren acciones adicionales.
    }
}

// TODO (UT3): Filtrar parámetro GET 'categoria' para filtrar los productos mostrados
$categoria_filtro = filter_input(INPUT_GET, 'categoria');
if (!in_array($categoria_filtro, ['Todas', 'Procesadores', 'Graficas', 'Perifericos'], true)) {
    $categoria_filtro = 'Todas';
}

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Catálogo de Productos</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo htmlspecialchars($mensaje); ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo htmlspecialchars($error_msg); ?></div><?php endif; ?>

    <form method="GET" action="catalogo.php" style="max-width: 300px;">
        <label>Filtrar por categoría:</label>
        <select name="categoria" onchange="this.form.submit()">
            <option value="Todas">Todas</option>
            <option value="Procesadores" <?php if($categoria_filtro=='Procesadores') echo 'selected'; ?>>Procesadores</option>
            <option value="Graficas" <?php if($categoria_filtro=='Graficas') echo 'selected'; ?>>Gráficas</option>
            <option value="Perifericos" <?php if($categoria_filtro=='Perifericos') echo 'selected'; ?>>Periféricos</option>
        </select>
    </form>

    <div class="grid">
        <?php
        // TODO (UT3): Recorrer $_SESSION['catalogo'] con foreach ($id => $prod)
        // Aplicar filtro de categoría y pintar cada tarjeta HTML como el siguiente ejemplo:
        $hay_productos = false;
        foreach ($_SESSION['catalogo'] as $id => $prod):
            if ($categoria_filtro !== 'Todas' && $prod['categoria'] !== $categoria_filtro) {
                continue;
            }
            $hay_productos = true;
            $precio_iva = calcularPrecioConIVA((float) $prod['precio']);
        ?>
        <div class="card">
            <div>
                <span class="badge"><?php echo htmlspecialchars($prod['categoria']); ?></span>
                <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                <p>Precio (IVA incl.): <strong><?php echo number_format($precio_iva, 2, ',', '.'); ?> €</strong></p>
                <p>Stock disponible: <strong><?php echo (int) $prod['stock']; ?></strong> uds.</p>
            </div>
            <form method="POST" action="catalogo.php">
                <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                <input type="number" name="cantidad" value="1" min="1" max="<?php echo (int) $prod['stock']; ?>">
                <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
            </form>
        </div>
        <?php endforeach; ?>

        <?php if (!$hay_productos): ?>
            <p>No hay productos disponibles en esta categoría.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
