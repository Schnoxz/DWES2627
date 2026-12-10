<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Sin sesión no se entra: vuelta al login antes de imprimir HTML
if (!isset($_SESSION['usuario'])) {
    header('Location: index.php?redirigido=true');
    exit;
}

// ---------- COOKIES ----------
$sieteDias = time() + 7 * 24 * 60 * 60;

// Cambiar idioma (solo se aceptan 'es' y 'en')
$lang = filter_input(INPUT_GET, 'lang');
if (in_array($lang, ['es', 'en'])) {
    setcookie('idioma', $lang, $sieteDias, '/');
    header('Location: catalogo.php');
    exit;
}

// Cambiar tema (solo se aceptan 'claro' y 'oscuro')
$temaNuevo = filter_input(INPUT_GET, 'tema');
if (in_array($temaNuevo, ['claro', 'oscuro'])) {
    setcookie('tema', $temaNuevo, $sieteDias, '/');
    header('Location: catalogo.php');
    exit;
}

// Resetear preferencias: se borran las cookies poniéndoles una fecha pasada
if (filter_input(INPUT_GET, 'reset_cookies')) {
    setcookie('idioma', '', time() - 3600, '/');
    setcookie('tema', '', time() - 3600, '/');
    setcookie('visitas', '', time() - 3600, '/');
    header('Location: catalogo.php');
    exit;
}

// Contador de visitas: lo que llega de la cookie es texto, por eso (int)
$visitas = (int) ($_COOKIE['visitas'] ?? 0) + 1;
setcookie('visitas', $visitas, $sieteDias, '/');
$_COOKIE['visitas'] = $visitas; // para que la cabecera muestre ya el valor nuevo

$mensaje = '';
$error_msg = '';

// ---------- AÑADIR AL CARRITO ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id       = filter_input(INPUT_POST, 'id_producto', FILTER_SANITIZE_SPECIAL_CHARS);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

    try {
        if (!isset($_SESSION['catalogo'][$id])) {
            throw new Exception("El producto no existe.");
        }
        // Se pasa $_SESSION['carrito'] por referencia: la función lo modifica directamente
        actualizarCarrito($_SESSION['carrito'], $id, $cantidad, $_SESSION['catalogo'][$id]['stock']);
        $mensaje = "Añadido al carrito: " . $_SESSION['catalogo'][$id]['nombre'];
    } catch (Exception $e) {
        $error_msg = $e->getMessage();
    } finally {
        // Se ejecuta siempre, haya error o no: cuenta los intentos de añadir
        $_SESSION['intentos'] = ($_SESSION['intentos'] ?? 0) + 1;
    }
}

// Categoría elegida en el desplegable (por defecto, todas)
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
            <?php
            // Si hay filtro y el producto no es de esa categoría, se salta
            if ($categoria_filtro !== 'Todas' && $prod['categoria'] !== $categoria_filtro) {
                continue;
            }
            ?>
            <div class="card">
                <div>
                    <span class="badge"><?php echo $prod['categoria']; ?></span>
                    <h3><?php echo htmlspecialchars($prod['nombre']); ?></h3>
                    <p>Precio (IVA incl.): <strong><?php echo number_format(calcularPrecioConIVA($prod['precio']), 2); ?> €</strong></p>
                    <p>Stock disponible: <strong><?php echo $prod['stock']; ?></strong> uds.</p>
                </div>
                <form method="POST" action="catalogo.php">
                    <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                    <input type="number" name="cantidad" value="1" min="1">
                    <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>