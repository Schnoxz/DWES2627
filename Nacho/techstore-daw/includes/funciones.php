<?php
// Calcula el precio final aplicando el IVA indicado (21 % por defecto).
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return round((float) $precio * (1 + (float) $iva), 2);
}

// Añade unidades al carrito modificando el array original por referencia.
// Lanza una excepción si la cantidad no es válida o supera el stock disponible.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    $cantidad = (int) $cantidad;
    $stockMax = (int) $stockMax;

    if ($cantidad <= 0) {
        throw new Exception("La cantidad debe ser mayor que cero.");
    }

    if ($stockMax < 0) {
        throw new Exception("El stock disponible no es válido.");
    }

    $cantidadActual = isset($carrito[$idProducto]) ? (int) $carrito[$idProducto] : 0;

    if ($cantidadActual + $cantidad > $stockMax) {
        throw new Exception("No hay stock suficiente. Stock disponible: " . $stockMax . " uds.");
    }

    $carrito[$idProducto] = $cantidadActual + $cantidad;
}

// Calcula el total del carrito con IVA y aplica la función callback recibida.
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento) {
    if (!is_callable($callbackDescuento)) {
        throw new Exception("El callback de descuento no es válido.");
    }

    $total = 0.0;

    foreach ($carrito as $idProducto => $cantidad) {
        if (!isset($catalogo[$idProducto])) {
            continue;
        }

        $total += calcularPrecioConIVA($catalogo[$idProducto]['precio']) * (int) $cantidad;
    }

    return round((float) $callbackDescuento($total), 2);
}
