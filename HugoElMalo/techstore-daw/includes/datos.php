<?php
$usuarios_base = [
    'admin' => ['clave' => '1234', 'rol' => 'admin', 'nombre' => 'Administrador'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente', 'nombre' => 'Usuario'],
    'editor' => ['clave' => '1234', 'rol' => 'cliente', 'nombre' => 'Editor']
];

$catalogo_base = [
    'P01' => ['nombre' => 'Intel Core i5-12400F', 'categoria' => 'Procesadores', 'precio' => 159.99, 'stock' => 10],
    'P02' => ['nombre' => 'AMD Ryzen 5 5600X', 'categoria' => 'Procesadores', 'precio' => 189.99, 'stock' => 8],
    'P03' => ['nombre' => 'NVIDIA RTX 4060', 'categoria' => 'Graficas', 'precio' => 329.99, 'stock' => 5],
    'P04' => ['nombre' => 'AMD Radeon RX 7600', 'categoria' => 'Graficas', 'precio' => 289.99, 'stock' => 6],
    'P05' => ['nombre' => 'Teclado mecánico Logitech G413', 'categoria' => 'Perifericos', 'precio' => 79.99, 'stock' => 15],
    'P06' => ['nombre' => 'Ratón Logitech G502', 'categoria' => 'Perifericos', 'precio' => 59.99, 'stock' => 12]
];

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
