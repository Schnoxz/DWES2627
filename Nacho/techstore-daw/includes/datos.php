<?php
// Usuarios autorizados indexados por nombre de usuario.
$usuarios_base = [
    'admin' => [
        'nombre' => 'admin',
        'clave' => '1234',
        'rol' => 'admin'
    ],
    'usuario' => [
        'nombre' => 'usuario',
        'clave' => '1234',
        'rol' => 'cliente'
    ],
    'editor' => [
        'nombre' => 'editor',
        'clave' => '1234',
        'rol' => 'cliente'
    ]
];

// Catálogo inicial indexado por ID de producto.
$catalogo_base = [
    'P01' => [
        'nombre' => 'AMD Ryzen 7 7800X3D',
        'categoria' => 'Procesadores',
        'precio' => 389.90,
        'stock' => 8
    ],
    'P02' => [
        'nombre' => 'Intel Core i5-14600K',
        'categoria' => 'Procesadores',
        'precio' => 319.00,
        'stock' => 10
    ],
    'P03' => [
        'nombre' => 'NVIDIA GeForce RTX 4070',
        'categoria' => 'Graficas',
        'precio' => 599.00,
        'stock' => 5
    ],
    'P04' => [
        'nombre' => 'AMD Radeon RX 7800 XT',
        'categoria' => 'Graficas',
        'precio' => 519.00,
        'stock' => 4
    ],
    'P05' => [
        'nombre' => 'Teclado mecánico RGB',
        'categoria' => 'Perifericos',
        'precio' => 79.90,
        'stock' => 15
    ],
    'P06' => [
        'nombre' => 'Ratón gaming inalámbrico',
        'categoria' => 'Perifericos',
        'precio' => 49.90,
        'stock' => 20
    ]
];

// Textos de la interfaz para soporte multi-idioma.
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
