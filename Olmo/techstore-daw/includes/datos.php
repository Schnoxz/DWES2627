<?php
// TODO (UT3): Definir el array asociativo multidimensional $usuarios_base
// Debe contener: 'admin' (clave '1234', rol 'admin'), 'usuario' (clave '1234', rol 'cliente') y 'editor' (clave '1234', rol 'cliente')
$usuarios_base = [
    'admin' => ['clave' => '1234', 'rol' => 'admin'],
    'usuario' => ['clave' => '1234', 'rol' => 'cliente'],
    'editor' => ['clave' => '1234', 'rol' => 'cliente'],
];

// TODO (UT3): Definir el array multidimensional $catalogo_base indexado por ID ('P01', 'P02', ...)
// Campos por producto: 'nombre', 'categoria' ('Procesadores', 'Graficas', 'Perifericos'), 'precio' (float), 'stock' (int)
$catalogo_base = [
   'P01' => [
        'nombre' => 'Nvidia RTX 5090',
        'categoria' => 'Graficas',
        'precio' => 1999.99,
        'stock' => 10
   ],
   'P02' => [
        'nombre' => 'Intel Core i5',
        'categoria' => 'Procesadores',
        'precio' => 199.99,
        'stock' => 15
   ],
   'P03' => [
        'nombre' => 'Ratón Gaming',
        'categoria' => 'Perifericos',
        'precio' => 29.95,
        'stock' => 20
   ],
   'P04' => [
        'nombre' => 'AMD Ryzen 7',
        'categoria' => 'Procesadores',
        'precio' => 329.99,
        'stock' => 12
   ],
   'P05' => [
        'nombre' => 'AMD Radeon RX 7800',
        'categoria' => 'Graficas',
        'precio' => 549.99,
        'stock' => 8
   ],
   'P06' => [
        'nombre' => 'Teclado Mecánico',
        'categoria' => 'Perifericos',
        'precio' => 79.99,
        'stock' => 25
   ]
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