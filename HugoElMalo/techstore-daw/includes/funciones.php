<?php
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return $precio + ($precio * $iva);
}

function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    if ($cantidad <= 0) {
        throw new Exception('La cantidad debe ser mayor que 0.');
    }
    if ($cantidad > $stockMax) {
        throw new Exception('No hay stock suficiente. Stock disponible: ' . $stockMax);
    }

    if (isset($carrito[$idProducto])) {
        $nuevaCantidad = $carrito[$idProducto] + $cantidad;
        if ($nuevaCantidad > $stockMax) {
            throw new Exception('No hay stock suficiente. Stock disponible: ' . $stockMax);
        }
        $carrito[$idProducto] = $nuevaCantidad;
    } else {
        $carrito[$idProducto] = $cantidad;
    }
}

function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento) {
    $total = 0;
    foreach ($carrito as $id => $cantidad) {
        if (isset($catalogo[$id])) {
            $precioIva = calcularPrecioConIVA($catalogo[$id]['precio']);
            $total = $total + ($precioIva * $cantidad);
        }
    }
    return $callbackDescuento($total);
}
