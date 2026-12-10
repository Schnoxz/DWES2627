<?php
// TODO (UT3): Función con parámetro por defecto ($iva = 0.21) que devuelva el precio con IVA
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return $precio * (1 + $iva);
}

// TODO (UT3): Función con paso por referencia (&$carrito) para añadir/modificar unidades.
// Debe lanzar una Exception si $cantidad <= 0 o si supera el $stockMax disponible.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    if ($cantidad <= 0) {
        throw new Exception('La cantidad debe ser mayor que 0.');
    }

    $cantidadActual = $carrito[$idProducto] ?? 0;

    if (($cantidadActual + $cantidad) > $stockMax) {
        throw new Exception('No hay stock suficiente para añadir esa cantidad.');
    }

    $carrito[$idProducto] = $cantidadActual + $cantidad;
}

// TODO (UT3): Función que reciba una función callback como argumento para calcular totales o aplicar descuentos
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento) {
    $total = 0;

    foreach ($carrito as $idProducto => $cantidad) {
        if (!isset($catalogo[$idProducto])) {
            continue;
        }

        $total += calcularPrecioConIVA($catalogo[$idProducto]['precio']) * $cantidad;
    }

    return $callbackDescuento($total);
}