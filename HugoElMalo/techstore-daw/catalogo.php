<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

if (filter_input(INPUT_GET, 'reset_cookies') !== null) {
    setcookie('idioma', '', time() - 3600, '/');
    setcookie('tema', '', time() - 3600, '/');
    setcookie('visitas', '', time() - 3600, '/');
    header('Location: catalogo.php');
    exit;
}

$lang = filter_input(INPUT_GET, 'lang');
if ($lang == 'es' || $lang == 'en') {
    setcookie('idioma', $lang, time() + 7 * 24 * 60 * 60, '/');
    $_COOKIE['idioma'] = $lang;
}

$tema_get = filter_input(INPUT_GET, 'tema');
if ($tema_get == 'claro' || $tema_get == 'oscuro') {
    setcookie('tema', $tema_get, time() + 7 * 24 * 60 * 60, '/');
    $_COOKIE['tema'] = $tema_get;
}

if (!isset($_COOKIE['visitas'])) {
    $visitas_nuevas = 1;
} else {
    $visitas_nuevas = (int) $_COOKIE['visitas'] + 1;
}
setcookie('visitas', (string) $visitas_nuevas, time() + 7 * 24 * 60 * 60, '/');
$_COOKIE['visitas'] = (string) $visitas_nuevas;

$mensaje = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if ($id_producto === null || $id_producto === false || $cantidad === false || $cantidad === null) {
            throw new Exception('Datos del producto no válidos.');
        }
        if (!isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception('El producto no existe.');
        }

        $stockMax = $_SESSION['catalogo'][$id_producto]['stock'];
        actualizarCarrito($_SESSION['carrito'], $id_producto, $cantidad, $stockMax);
        $mensaje = 'Producto añadido al carrito correctamente.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // Proceso de añadir al carrito finalizado
    }
}

$categoria_filtro = filter_input(INPUT_GET, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS);
if ($categoria_filtro === null || $categoria_filtro === false || $categoria_filtro == '') {
    $categoria_filtro = 'Todas';
}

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
        <?php
        foreach ($_SESSION['catalogo'] as $id => $prod) {
            if ($categoria_filtro != 'Todas' && $prod['categoria'] != $categoria_filtro) {
                continue;
            }
            $precioConIva = calcularPrecioConIVA($prod['precio']);
        ?>
        <div class="card">
            <div>
                <span class="badge"><?php echo htmlspecialchars($prod['categoria']); ?></span>
                <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                <p>Precio (IVA incl.): <strong><?php echo number_format($precioConIva, 2); ?> €</strong></p>
                <p>Stock disponible: <strong><?php echo (int) $prod['stock']; ?></strong> uds.</p>
            </div>
            <form method="POST" action="catalogo.php">
                <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                <input type="number" name="cantidad" value="1" min="1">
                <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
            </form>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>
