<?php
// Función con parámetro por defecto ($iva = 0.21) que devuelve el precio con IVA.
function calcularPrecioConIVA($precio, $iva = 0.21) {
    return $precio * (1 + $iva);
}

// Función con paso por referencia (&$carrito) para añadir/modificar unidades.
// Lanza una Exception si $cantidad <= 0 o si supera el $stockMax disponible.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax) {
    if (!is_numeric($cantidad) || (int) $cantidad <= 0) {
        throw new Exception('La cantidad debe ser un número mayor que cero.');
    }

    $cantidad = (int) $cantidad;
    $actual = isset($carrito[$idProducto]) ? (int) $carrito[$idProducto] : 0;

    if (($actual + $cantidad) > (int) $stockMax) {
        throw new Exception('No hay stock suficiente. Stock disponible: ' . (int) $stockMax . ' uds.');
    }

    $carrito[$idProducto] = $actual + $cantidad;
}

// Función que recibe una función callback como argumento para calcular totales o aplicar descuentos.
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento = null) {
    $total = 0.0;

    foreach ($carrito as $idProducto => $cantidad) {
        if (isset($catalogo[$idProducto])) {
            $total += calcularPrecioConIVA($catalogo[$idProducto]['precio']) * (int) $cantidad;
        }
    }

    if (is_callable($callbackDescuento)) {
        $total = $callbackDescuento($total);
    }

    return $total;
}
