<?php
// Devuelve el precio con IVA. Si no se indica $iva, se usa el 21 % (parámetro por defecto)
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return $precio * (1 + $iva);
}

// Añade unidades de un producto al carrito.
// &$carrito: se modifica el carrito original (paso por referencia), no una copia.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    // Cantidad no válida (vacía, texto, 0 o negativa)
    if (!is_numeric($cantidad) || $cantidad <= 0) {
        throw new Exception("La cantidad debe ser un número mayor que 0.");
    }

    // Unidades que ya había de ese producto en el carrito (0 si no había)
    $yaEnCarrito = $carrito[$idProducto] ?? 0;

    // No se puede tener en el carrito más unidades que el stock
    if ($yaEnCarrito + $cantidad > $stockMax) {
        throw new Exception("No hay stock suficiente (máximo $stockMax uds.).");
    }

    $carrito[$idProducto] = $yaEnCarrito + $cantidad;
}

// Calcula el total del carrito (con IVA) y aplica la función $callbackDescuento al resultado
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento) {
    $total = 0;
    foreach ($carrito as $id => $cantidad) {
        $total += calcularPrecioConIVA($catalogo[$id]['precio']) * $cantidad;
    }
    return $callbackDescuento($total);
}
