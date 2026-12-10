<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Proteger la página: sin sesión no se muestra el catálogo.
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

// Resetear las cookies de preferencias.
if (filter_input(INPUT_GET, 'reset_cookies') === '1') {
    foreach (['idioma', 'tema', 'visitas', 'ultimo_usuario'] as $cookie) {
        setcookie($cookie, '', time() - 3600, '/');
        unset($_COOKIE[$cookie]);
    }

    header('Location: catalogo.php');
    exit;
}

// Cambiar idioma mediante cookie (7 días).
$lang = filter_input(INPUT_GET, 'lang');
if (in_array($lang, ['es', 'en'], true)) {
    setcookie('idioma', $lang, time() + 7 * 86400, '/');
    $_COOKIE['idioma'] = $lang;
}

// Cambiar tema mediante cookie (7 días).
$tema_param = filter_input(INPUT_GET, 'tema');
if (in_array($tema_param, ['claro', 'oscuro'], true)) {
    setcookie('tema', $tema_param, time() + 7 * 86400, '/');
    $_COOKIE['tema'] = $tema_param;
}

$mensaje = '';
$error_msg = '';

// Añadir productos al carrito.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = filter_input(INPUT_POST, 'id_producto');
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if (!is_string($id_producto) || !isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception('Producto no válido.');
        }

        if ($cantidad === false || $cantidad === null) {
            throw new Exception('La cantidad no es válida.');
        }

        $stock = (int) $_SESSION['catalogo'][$id_producto]['stock'];
        actualizarCarrito($_SESSION['carrito'], $id_producto, $cantidad, $stock);
        $mensaje = 'Producto añadido al carrito correctamente.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        $error_msg = trim($error_msg);
    }
}

$categorias_validas = ['Todas', 'Procesadores', 'Graficas', 'Perifericos'];
$categoria_filtro = filter_input(INPUT_GET, 'categoria') ?? 'Todas';
if (!in_array($categoria_filtro, $categorias_validas, true)) {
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
        <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
            <?php if ($categoria_filtro !== 'Todas' && $prod['categoria'] !== $categoria_filtro) continue; ?>
            <div class="card">
                <div>
                    <span class="badge"><?php echo htmlspecialchars($prod['categoria']); ?></span>
                    <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                    <p>Precio (IVA incl.): <strong><?php echo number_format(calcularPrecioConIVA($prod['precio']), 2, ',', '.'); ?> €</strong></p>
                    <p>Stock disponible: <strong><?php echo (int) $prod['stock']; ?></strong> uds.</p>
                </div>
                <form method="POST" action="catalogo.php">
                    <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                    <input type="number" name="cantidad" value="1" min="1" max="<?php echo (int) $prod['stock']; ?>">
                    <button type="submit" class="btn btn-primary" style="width:100%" <?php if ((int) $prod['stock'] <= 0) echo 'disabled'; ?>>Añadir al carrito</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
