<?php

$productos = [
    [
        'id' => 1,
        'nombre' => 'Computadora Laptop',
        'marca' => 'Apple',
        'precio_unitario' => 50000.00,
        'cantidad' => 10,
        'precio_venta' => 65000.00,
        'fecha_alta' => '2026-11-20',
        'ganancia' => 15000.00
    ],
    [
        'id' => 2,
        'nombre' => 'Iphone DUO',
        'marca' => 'Apple',
        'precio_unitario' => 30000.00,
        'cantidad' => 10,
        'precio_venta' => 40000.00,
        'fecha_alta' => '2026-11-20'
    ],
    [
        'id' => 3,
        'nombre' => 'Bocinas Inalambrica',
        'marca' => 'JBL',
        'precio_unitario' => 4000.00,
        'cantidad' => 10,
        'precio_venta' => 5000.00,
        'fecha_alta' => '2026-11-20'
    ],
    [
        'id' => 4,
        'nombre' => 'Teclado Inalambrica',
        'marca' => 'HP',
        'precio_unitario' => 500.00,
        'cantidad' => 15,
        'precio_venta' => 800.00,
        'fecha_alta' => '2026-12-01'
    ]
];

$respuesta = [
    'status' => true,
    'mensaje' => 'Productos obtenidos correctamente',
    'total' => count($productos),
    'productos' => $productos
];

echo json_encode($respuesta);

exit;
