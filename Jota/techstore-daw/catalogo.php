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
$lang = filter_input(INPUT_GET, 'lang', FILTER_SANITIZE_SPECIAL_CHARS);
if ($lang === 'es' || $lang === 'en') {
    setcookie('idioma', $lang, time() + 60 * 60 * 24 * 7, '/');
    $_COOKIE['idioma'] = $lang;
    header('Location: catalogo.php');
    exit;
}

$tema = filter_input(INPUT_GET, 'tema', FILTER_SANITIZE_SPECIAL_CHARS);
if ($tema === 'claro' || $tema === 'oscuro') {
    setcookie('tema', $tema, time() + 60 * 60 * 24 * 7, '/');
    $_COOKIE['tema'] = $tema;
    header('Location: catalogo.php');
    exit;
}

$reset_cookies = filter_input(INPUT_GET, 'reset_cookies', FILTER_VALIDATE_INT);
if ($reset_cookies) {
    foreach (['idioma', 'tema', 'visitas', 'ultimo_usuario'] as $nombre_cookie) {
        setcookie($nombre_cookie, '', time() - 3600, '/');
        unset($_COOKIE[$nombre_cookie]);
    }
    header('Location: catalogo.php');
    exit;
}

$visitas_actuales = (int) ($_COOKIE['visitas'] ?? 0);
$visitas_nuevas = $visitas_actuales + 1;
setcookie('visitas', (string) $visitas_nuevas, time() + 60 * 60 * 24 * 7, '/');
$_COOKIE['visitas'] = (string) $visitas_nuevas;

$mensaje = '';
$error_msg = '';

// TODO (UT3/UT4): Si llega petición POST para añadir al carrito:
// Filtrar 'id_producto' y 'cantidad' con filter_input().
// Usar bloque try / catch / finally llamando a actualizarCarrito() y capturando Exception en $error_msg.
$id_producto = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

if ($id_producto !== null && $cantidad !== null && $cantidad !== false) {
    try {
        if (!isset($_SESSION['catalogo'][$id_producto])) {
            throw new Exception('Producto no encontrado.');
        }

        actualizarCarrito(
            $_SESSION['carrito'],
            $id_producto,
            $cantidad,
            $_SESSION['catalogo'][$id_producto]['stock']
        );

        $mensaje = 'Producto añadido al carrito.';
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }
    }
}

// TODO (UT3): Filtrar parámetro GET 'categoria' para filtrar los productos mostrados
$categoria_filtro = filter_input(INPUT_GET, 'categoria', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'Todas';
if (!in_array($categoria_filtro, ['Todas', 'Procesadores', 'Graficas', 'Perifericos'], true)) {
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
        <?php foreach ($_SESSION['catalogo'] as $id => $prod): ?>
            <?php if ($categoria_filtro !== 'Todas' && $prod['categoria'] !== $categoria_filtro): ?>
                <?php continue; ?>
            <?php endif; ?>
            <div class="card">
                <div>
                    <span class="badge"><?php echo htmlspecialchars($prod['categoria']); ?></span>
                    <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                    <p>Precio (IVA incl.): <strong><?php echo number_format(calcularPrecioConIVA($prod['precio']), 2); ?> €</strong></p>
                    <p>Stock disponible: <strong><?php echo (int) $prod['stock']; ?></strong> uds.</p>
                </div>
                <form method="POST" action="catalogo.php">
                    <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id); ?>">
                    <input type="number" name="cantidad" value="1" min="1" max="<?php echo (int) $prod['stock']; ?>">
                    <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>