<?php
// TODO (UT3): Definir el array asociativo multidimensional $usuarios_base
// Debe contener: 'admin' (clave '1234', rol 'admin'), 'usuario' (clave '1234', rol 'cliente') y 'editor' (clave '1234', rol 'cliente')
$usuarios_base = [
    'admin'   => ['clave' => '1234', 'rol' => 'admin',   'nombre' => 'Administrador'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente', 'nombre' => 'Usuario'],
    'editor'  => ['clave' => '1234', 'rol' => 'cliente', 'nombre' => 'Editor'],
];

// TODO (UT3): Definir el array multidimensional $catalogo_base indexado por ID ('P01', 'P02', ...)
// Campos por producto: 'nombre', 'categoria' ('Procesadores', 'Graficas', 'Perifericos'), 'precio' (float), 'stock' (int)
$catalogo_base = [
    'P01' => ['nombre' => 'Intel Core i5-13600K', 'categoria' => 'Procesadores', 'precio' => 289.90, 'stock' => 8],
    'P02' => ['nombre' => 'AMD Ryzen 7 7800X3D', 'categoria' => 'Procesadores', 'precio' => 399.00, 'stock' => 5],
    'P03' => ['nombre' => 'NVIDIA GeForce RTX 4060', 'categoria' => 'Graficas', 'precio' => 329.00, 'stock' => 6],
    'P04' => ['nombre' => 'AMD Radeon RX 7600', 'categoria' => 'Graficas', 'precio' => 269.00, 'stock' => 4],
    'P05' => ['nombre' => 'Teclado mecánico Logitech G Pro', 'categoria' => 'Perifericos', 'precio' => 119.00, 'stock' => 10],
    'P06' => ['nombre' => 'Ratón Logitech G502', 'categoria' => 'Perifericos', 'precio' => 59.90, 'stock' => 12],
    'P07' => ['nombre' => 'Monitor LG UltraGear 24"', 'categoria' => 'Perifericos', 'precio' => 189.00, 'stock' => 7],
    'P08' => ['nombre' => 'Auriculares HyperX Cloud II', 'categoria' => 'Perifericos', 'precio' => 89.00, 'stock' => 9],
];

// TODO (UT3/UT4): Definir array asociativo $textos para soporte multi-idioma ('es' y 'en')
$textos = [
    'es' => [
        'bienvenida' => 'Bienvenido/a',
        'catalogo' => 'Catálogo',
        'carrito' => 'Carrito',
        'admin' => 'Panel Admin',
        'salir' => 'Cerrar sesión',
        'visitas' => 'Visitas a la tienda'
    ],
    'en' => [
        'bienvenida' => 'Welcome',
        'catalogo' => 'Catalog',
        'carrito' => 'Cart',
        'admin' => 'Admin Panel',
        'salir' => 'Logout',
        'visitas' => 'Store visits'
    ]
];