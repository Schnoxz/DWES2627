<?php

// $usuarios_base
// Las tres cuentas de prueba que pide el README. La clave es el usuario y cada
// ficha guarda la contraseña, el rol y el nombre que se pinta en la cabecera.
$usuarios_base = [
  'admin' => [
    'clave' => '1234',
    'rol' => 'admin',
    'nombre' => 'Administrador'
  ],
  'usuario' => [
    'clave' => '1234',
    'rol' => 'cliente',
    'nombre' => 'Cliente Uno'
  ],
  'editor' => [
    'clave' => '1234',
    'rol' => 'cliente',
    'nombre' => 'Cliente Dos'
  ]
];

// $catalogo_base
// Seis productos repartidos en las tres categorías del filtro. El precio va sin
// IVA, porque el impuesto se aplica al pintar; el stock es la unidad máxima que
// se puede meter en el carrito.
$catalogo_base = [
  'P01' => [
    'nombre' => 'AMD Ryzen 5 7600',
    'categoria' => 'Procesadores',
    'precio' => 229.90,
    'stock' => 12
  ],
  'P02' => [
    'nombre' => 'Intel Core i5-14400F',
    'categoria' => 'Procesadores',
    'precio' => 189.95,
    'stock' => 8
  ],
  'P03' => [
    'nombre' => 'NVIDIA RTX 4060 8GB',
    'categoria' => 'Graficas',
    'precio' => 319.00,
    'stock' => 5
  ],
  'P04' => [
    'nombre' => 'AMD Radeon RX 7600 8GB',
    'categoria' => 'Graficas',
    'precio' => 279.50,
    'stock' => 4
  ],
  'P05' => [
    'nombre' => 'Teclado mecánico K70',
    'categoria' => 'Perifericos',
    'precio' => 89.99,
    'stock' => 20
  ],
  'P06' => [
    'nombre' => 'Ratón Logitech G502',
    'categoria' => 'Perifericos',
    'precio' => 49.95,
    'stock' => 30
  ]
];

// $textos
// Dos idiomas con las mismas claves para que la cabecera no tenga que saber
// cuál está activo: pide la clave y le devuelve el texto.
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
