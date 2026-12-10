<?php
// TODO (UT3): Función con parámetro por defecto ($iva = 0.21) que devuelva el precio con IVA
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return $precio + ($precio * $iva);
}

// TODO (UT3): Función con paso por referencia (&$carrito) para añadir/modificar unidades.
// Debe lanzar una Exception si $cantidad <= 0 o si supera el $stockMax disponible.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    $cantidad = (int) $cantidad;
    $stockMax = (int) $stockMax;

    if ($cantidad <= 0) {
        throw new Exception('La cantidad debe ser mayor que 0.');
    }

    $cantidadActual = isset($carrito[$idProducto]) ? (int) $carrito[$idProducto] : 0;
    $nuevaCantidad = $cantidadActual + $cantidad;

    if ($nuevaCantidad > $stockMax) {
        throw new Exception('No hay stock suficiente para la cantidad solicitada.');
    }

    $carrito[$idProducto] = $nuevaCantidad;
}

// TODO (UT3): Función que reciba una función callback como argumento para calcular totales o aplicar descuentos
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento = null) {
    if (!is_array($carrito) || !is_array($catalogo)) {
        return 0.0;
    }

    $subtotal = 0.0;

    foreach ($carrito as $idProducto => $cantidad) {
        if (!isset($catalogo[$idProducto])) {
            continue;
        }

        $cantidad = is_numeric($cantidad) ? (int) $cantidad : 0;

        if ($cantidad <= 0) {
            continue;
        }

        $precioUnitario = calcularPrecioConIVA((float) $catalogo[$idProducto]['precio']);
        $subtotal += $precioUnitario * $cantidad;
    }

    if (is_callable($callbackDescuento)) {
        return (float) $callbackDescuento($subtotal);
    }

    return $subtotal;
}