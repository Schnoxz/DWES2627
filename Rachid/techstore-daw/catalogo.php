<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Verificar sesión activa; si no existe, redirigir a index.php?redirigido=true.
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

// Asegurar que el catálogo y el carrito existen en la sesión.
if (!isset($_SESSION['catalogo'])) {
    $_SESSION['catalogo'] = $catalogo_base;
}
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Gestionar cookies: idioma (7 días).
$lang = filter_input(INPUT_GET, 'lang');
if ($lang === 'es' || $lang === 'en') {
    setcookie('idioma', $lang, time() + 7 * 24 * 60 * 60, '/');
    $_COOKIE['idioma'] = $lang;
}

// Gestionar cookies: tema (7 días).
$temaGet = filter_input(INPUT_GET, 'tema');
if ($temaGet === 'claro' || $temaGet === 'oscuro') {
    setcookie('tema', $temaGet, time() + 7 * 24 * 60 * 60, '/');
    $_COOKIE['tema'] = $temaGet;
}

// Resetear preferencias y contador de visitas.
if (filter_input(INPUT_GET, 'reset_cookies')) {
    setcookie('idioma', '', time() - 1000, '/');
    setcookie('tema', '', time() - 1000, '/');
    setcookie('visitas', '', time() - 1000, '/');
    unset($_COOKIE['idioma'], $_COOKIE['tema'], $_COOKIE['visitas']);
}

// Contador de visitas con casting (int).
$visitasActuales = isset($_COOKIE['visitas']) ? (int) $_COOKIE['visitas'] : 0;
$nuevasVisitas = $visitasActuales + 1;
setcookie('visitas', (string) $nuevasVisitas, time() + 7 * 24 * 60 * 60, '/');
$_COOKIE['visitas'] = (string) $nuevasVisitas;

$mensaje = '';
$error_msg = '';

// Petición POST para añadir al carrito.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProducto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if (!$idProducto || !isset($_SESSION['catalogo'][$idProducto])) {
            throw new Exception('Producto no válido.');
        }
        if ($cantidad === false || $cantidad === null) {
            throw new Exception('Cantidad no válida.');
        }

        $stock = (int) $_SESSION['catalogo'][$idProducto]['stock'];
        actualizarCarrito($_SESSION['carrito'], $idProducto, $cantidad, $stock);
        $mensaje = 'Producto añadido al carrito correctamente.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // Bloque finally presente para garantizar el flujo (UT3).
    }
}

// Filtrar parámetro GET 'categoria' para filtrar los productos mostrados.
$categoria_filtro = filter_input(INPUT_GET, 'categoria') ?? 'Todas';

require_once 'includes/cabecera.php';
?>
<div class="contenedor">
    <h1>Catálogo de Productos</h1>

    <?php if ($mensaje): ?><div class="alerta alerta-ok"><?php echo $mensaje; ?></div><?php endif; ?>
    <?php if ($error_msg): ?><div class="alerta alerta-error"><?php echo $error_msg; ?></div><?php endif; ?>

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
            <?php $precioIVA = calcularPrecioConIVA($prod['precio']); ?>
            <div class="card">
                <div>
                    <span class="badge"><?php echo htmlspecialchars($prod['categoria']); ?></span>
                    <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                    <p>Precio (IVA incl.): <strong><?php echo number_format($precioIVA, 2, '.', ''); ?> €</strong></p>
                    <p>Stock disponible: <strong><?php echo (int) $prod['stock']; ?></strong> uds.</p>
                </div>
                <form method="POST" action="catalogo.php">
                    <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                    <input type="number" name="cantidad" value="1" min="1">
                    <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
