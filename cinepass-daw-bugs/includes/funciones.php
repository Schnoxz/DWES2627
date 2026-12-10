<?php
function calcularPrecioConGastos($precioBase, $gastosGestion = 1.50) {
    return round($precioBase + $gastosGestion, 2);
}

// BUG 3 (UT3): Falta el ampersand (&) delante de $reserva. Se modifica una copia local y $_SESSION['reserva'] queda vacía.
function agregarButacas($reserva, $idPeli, $cantidad, $butacasDisponibles) {
    if ($cantidad <= 0) {
        throw new Exception("La cantidad de entradas debe ser mayor que cero.");
    }
    $yaReservadas = $reserva[$idPeli] ?? 0;
    if (($yaReservadas + $cantidad) > $butacasDisponibles) {
        throw new Exception("No quedan suficientes butacas libres para esta sesión (Disponibles: $butacasDisponibles).");
    }
    $reserva[$idPeli] = $yaReservadas + $cantidad;
}

function descuentoSocio($importe) {
    // 15% de descuento para socios
    return round($importe * 0.85, 2);
}

function tarifaNormal($importe) {
    return round($importe, 2);
}

function calcularTotalEntradas($reserva, $cartelera, $callbackTarifa) {
    $total = 0;
    foreach ($reserva as $idPeli => $numEntradas) {
        // BUG 4 (UT3): El acumulador $total se reinicia a 0 en cada iteración del bucle
        $total = 0;
        if (isset($cartelera[$idPeli])) {
            $precioUnitario = calcularPrecioConGastos($cartelera[$idPeli]['precio']);
            $total += $precioUnitario * $numEntradas;
        }
    }
    return $callbackTarifa($total);
}
