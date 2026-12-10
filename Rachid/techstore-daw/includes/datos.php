<?php
// Array asociativo multidimensional de usuarios base.
$usuarios_base = [
    'admin'   => ['clave' => '1234', 'rol' => 'admin'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente'],
    'editor'  => ['clave' => '1234', 'rol' => 'cliente'],
];

// Catálogo inicial indexado por ID (mínimo 6 productos de 3 categorías).
$catalogo_base = [
    'P01' => [
        'nombre'    => 'AMD Ryzen 5 5600X',
        'categoria' => 'Procesadores',
        'precio'    => 189.90,
        'stock'     => 10,
    ],
    'P02' => [
        'nombre'    => 'Intel Core i7-12700K',
        'categoria' => 'Procesadores',
        'precio'    => 349.95,
        'stock'     => 5,
    ],
    'P03' => [
        'nombre'    => 'NVIDIA GeForce RTX 4060',
        'categoria' => 'Graficas',
        'precio'    => 319.00,
        'stock'     => 7,
    ],
    'P04' => [
        'nombre'    => 'AMD Radeon RX 7600',
        'categoria' => 'Graficas',
        'precio'    => 279.50,
        'stock'     => 4,
    ],
    'P05' => [
        'nombre'    => 'Teclado mecánico RGB',
        'categoria' => 'Perifericos',
        'precio'    => 59.99,
        'stock'     => 20,
    ],
    'P06' => [
        'nombre'    => 'Ratón inalámbrico',
        'categoria' => 'Perifericos',
        'precio'    => 29.90,
        'stock'     => 30,
    ],
];

// Array asociativo $textos para soporte multi-idioma ('es' y 'en').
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
