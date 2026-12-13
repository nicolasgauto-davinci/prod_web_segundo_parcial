<?php

return [
    'areas' => [
        'ventas' => [
            'nombre' => 'Ventas y Pedidos',
            'email' => env('CONTACTO_EMAIL_VENTAS', 'ventas@cityfarmac.com'),
        ],
        'farmacia' => [
            'nombre' => 'Consultas Farmacéuticas',
            'email' => env('CONTACTO_EMAIL_FARMACIA', 'farmacia@cityfarmac.com'),
        ],
        'perfumeria' => [
            'nombre' => 'Perfumería',
            'email' => env('CONTACTO_EMAIL_PERFUMERIA', 'perfumeria@cityfarmac.com'),
        ],
        'reclamos' => [
            'nombre' => 'Atención al Cliente / Reclamos',
            'email' => env('CONTACTO_EMAIL_RECLAMOS', 'reclamos@cityfarmac.com'),
        ],
    ],
];