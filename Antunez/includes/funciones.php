<?php
/**
 * funciones.php — Librería de funciones propias (UT3).
 * Se incluye con require_once desde las páginas que la necesitan.
 */

/**
 * Calcula el precio con IVA.
 * El segundo parámetro tiene un valor por defecto (parámetro por defecto).
 */
function calcularPrecioConIVA(float $precio, float $iva = 0.21): float
{
    if ($precio < 0) {
        throw new Exception('El precio no puede ser negativo.');
    }
    return round($precio * (1 + $iva), 2);
}

/**
 * Añade o modifica unidades de un producto en el carrito.
 * El primer parámetro se pasa POR REFERENCIA (&), por eso los cambios
 * que hacemos dentro de la función se quedan en el array original.
 * Lanza una excepción si la cantidad no es válida o si no hay stock.
 */
function actualizarCarrito(array &$carrito, string $idProducto, int $cantidad, int $stockMax): void
{
    if ($cantidad <= 0) {
        throw new Exception('La cantidad debe ser mayor que cero.');
    }

    $enCarrito = $carrito[$idProducto] ?? 0;

    if ($enCarrito + $cantidad > $stockMax) {
        throw new Exception(
            'No hay stock suficiente: quedan ' . $stockMax . ' unidades y ya tienes ' . $enCarrito . ' en el carrito.'
        );
    }

    $carrito[$idProducto] = $enCarrito + $cantidad;
}

/**
 * Recorre el carrito, suma los precios con IVA y aplica al total la función
 * que recibe como CALLBACK (por ejemplo, un descuento).
 * Un callback es simplemente una función que se pasa como argumento.
 */
function procesarTotalCarrito(array $carrito, array $catalogo, callable $callbackDescuento): float
{
    $total = 0.0;

    foreach ($carrito as $idProducto => $cantidad) {
        if (!isset($catalogo[$idProducto])) {
            continue;
        }
        $precioConIVA = calcularPrecioConIVA((float) $catalogo[$idProducto]['precio']);
        $total += $precioConIVA * (int) $cantidad;
    }

    return round($callbackDescuento($total), 2);
}

/**
 * Descuento de ejemplo: 5 % a partir de 500 €. Es la función que se pasa
 * como callback a procesarTotalCarrito().
 */
function descuentoPorVolumen(float $total): float
{
    return $total >= 500 ? $total * 0.95 : $total;
}

/**
 * Formatea un número como precio en euros.
 */
function formatoEuros(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}
