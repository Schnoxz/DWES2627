<?php
error_reporting(E_ALL);
session_start();
require_once 'includes/datos.php';
require_once 'includes/funciones.php';

// Si no hay sesión se manda al login antes de imprimir nada, porque después de
// un solo echo ya no se puede usar header().
if (!isset($_SESSION['usuario'])) {
  header('Location: index.php?redirigido=true');
  exit;
}

// Cambio de idioma: se valida contra las claves de $textos y se guarda 7 días.
$idioma_get = filter_input(INPUT_GET, 'lang');
if ($idioma_get !== null && isset($textos[$idioma_get])) {
  setcookie('idioma', $idioma_get, time() + 60 * 60 * 24 * 7, '/');
  header('Location: catalogo.php');
  exit;
}

// Cambio de tema, con la misma caducidad y la misma lista de valores válidos.
$tema_get = filter_input(INPUT_GET, 'tema');
if ($tema_get == 'claro' || $tema_get == 'oscuro') {
  setcookie('tema', $tema_get, time() + 60 * 60 * 24 * 7, '/');
  header('Location: catalogo.php');
  exit;
}

// Reset: se caducan las tres cookies de preferencias y se recarga la página.
if (filter_input(INPUT_GET, 'reset_cookies')) {
  setcookie('idioma', '', time() - 1000, '/');
  setcookie('tema', '', time() - 1000, '/');
  setcookie('visitas', '', time() - 1000, '/');
  header('Location: catalogo.php');
  exit;
}

$mensaje = '';
$error_msg = '';

// Alta al carrito.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id_producto = filter_input(INPUT_POST, 'id_producto');
  $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

  try {
    if (!isset($_SESSION['catalogo'][$id_producto])) {
      throw new Exception('El producto no existe.');
    }

    if ($cantidad === false || $cantidad === null) {
      throw new Exception('La cantidad no es un número entero.');
    }

    // El stock que se pasa es el de la sesión, que es el que el admin cambia.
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
    // No se abre ningún recurso, así que el finally no tiene que cerrar nada.
    $cantidad = null;
  }
}

// El parámetro de categoría no se valida contra una lista porque el filtro
// simplemente compara con el campo del producto: si no coincide, no pinta nada.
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
        <?php
        foreach ($_SESSION['catalogo'] as $id => $producto) {
          // El filtro se aplica aquí y no antes para no copiar el array.
          if ($categoria_filtro != 'Todas' && $producto['categoria'] != $categoria_filtro) {
            continue;
          }

          $precio_con_iva = calcularPrecioConIVA($producto['precio']);
        ?>
        <div class="card">
            <div>
                <span class="badge"><?php echo $producto['categoria']; ?></span>
                <h3><?php echo $producto['nombre']; ?></h3>
                <p>Precio (IVA incl.): <strong><?php echo number_format($precio_con_iva, 2, ',', '.'); ?> €</strong></p>
                <p>Stock disponible: <strong><?php echo $producto['stock']; ?> uds.</strong></p>
            </div>
            <?php if ($producto['stock'] > 0): ?>
            <form method="POST" action="catalogo.php">
                <input type="hidden" name="id_producto" value="<?php echo $id; ?>">
                <input type="number" name="cantidad" value="1" min="1" max="<?php echo $producto['stock']; ?>">
                <button type="submit" class="btn btn-primary" style="width:100%">Añadir al carrito</button>
            </form>
            <?php else: ?>
                <p class="alerta alerta-error">Sin stock</p>
            <?php endif; ?>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>
