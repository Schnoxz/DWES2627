<?php

// calcularPrecioConIVA($precio, $iva = 0.21)
// Recibe un precio sin impuestos y el tipo de IVA, 21 % si no se indica otro.
// Devuelve el precio con IVA redondeado a dos decimales.
function calcularPrecioConIVA($precio, $iva = 0.21)
{
  // El 0.21 es el valor por defecto, así que la mayoría de llamadas pasan solo
  // el precio y el redondeo evita los céntimos fantasma al multiplicar floats.
  return round($precio * (1 + $iva), 2);
}

// actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax)
// Suma unidades de un producto al carrito controlando que la cantidad sea
// positiva y que no pase del stock. No devuelve nada: modifica el array.
function actualizarCarrito(&$carrito, $idProducto, $cantidad, $stockMax)
{
  if ($cantidad <= 0) {
    throw new Exception('La cantidad tiene que ser mayor que cero.');
  }

  // Si el producto ya estaba en el carrito se suman las unidades nuevas,
  // porque si no se perdería lo que el usuario había metido antes.
  $enCarrito = isset($carrito[$idProducto]) ? $carrito[$idProducto] : 0;

  if ($enCarrito + $cantidad > $stockMax) {
    throw new Exception(
      'No hay stock suficiente: quedan ' . ($stockMax - $enCarrito) . ' unidades.'
    );
  }

  // El & de la cabecera hace que este cambio se vea fuera de la función.
  $carrito[$idProducto] = $enCarrito + $cantidad;
}

// procesarTotalCarrito($carrito, $catalogo, $callbackDescuento)
// Suma el precio con IVA de cada línea por sus unidades y le pasa el total a la
// función que llega como argumento. Devuelve el total ya procesado.
function procesarTotalCarrito($carrito, $catalogo, $callbackDescuento)
{
  $total = 0;

  foreach ($carrito as $idProducto => $cantidad) {
    // Si el producto ya no está en el catálogo se salta en vez de romper la
    // página, porque el carrito vive en sesión y puede quedar desfasado.
    if (!isset($catalogo[$idProducto])) {
      continue;
    }

    $precioConIVA = calcularPrecioConIVA($catalogo[$idProducto]['precio']);
    $total = $total + $precioConIVA * $cantidad;
  }

  // El callback recibe el total y devuelve el total modificado, así sirve tanto
  // para aplicar un descuento como para no tocarlo.
  return $callbackDescuento($total);
}
