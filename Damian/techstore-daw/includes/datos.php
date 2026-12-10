<?php
// Usuarios de la tienda: la clave del array es el nombre de usuario
$usuarios_base = [
    'admin'   => ['clave' => '1234', 'rol' => 'admin'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente'],
    'editor'  => ['clave' => '1234', 'rol' => 'cliente'],
];

// Catálogo inicial indexado por ID (categorías SIN tilde para que coincidan con el filtro)
$catalogo_base = [
    'P01' => ['nombre' => 'Intel Core i5-13400F',   'categoria' => 'Procesadores', 'precio' => 189.99, 'stock' => 10],
    'P02' => ['nombre' => 'AMD Ryzen 7 7800X3D',    'categoria' => 'Procesadores', 'precio' => 399.90, 'stock' => 5],
    'P03' => ['nombre' => 'NVIDIA RTX 4060',        'categoria' => 'Graficas',     'precio' => 299.00, 'stock' => 8],
    'P04' => ['nombre' => 'AMD Radeon RX 7800 XT',  'categoria' => 'Graficas',     'precio' => 499.00, 'stock' => 3],
    'P05' => ['nombre' => 'Teclado mecánico RGB',   'categoria' => 'Perifericos',  'precio' => 59.95,  'stock' => 20],
    'P06' => ['nombre' => 'Ratón gaming 16000 DPI', 'categoria' => 'Perifericos',  'precio' => 34.50,  'stock' => 15],
];

// Textos de la web en español e inglés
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
