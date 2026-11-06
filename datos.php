<?php
$equipos = [
    [
        'nombre' => 'Osciloscopio Digital',
        'marca' => 'Tektronix',
        'modelo' => 'TBS1052B',
        'serie' => 'TK-98412',
        'codigo' => 'EQ-001',
        'sede' => 'Tesoro',
        'ubicacion'=> 'Toma de muestras',
        'id'=> '1',
        'ordenes' => [
            ['id_orden' => 'ORD-101', 'tipo' => 'Preventivo', 'fecha' => '2026-01-15', 'estado' => 'Cerrada', 'observacion' => 'reporte1.pdf'],
            ['id_orden' => 'ORD-108', 'tipo' => 'Calibración Metrología', 'fecha' => '2026-02-10', 'estado' => 'Cerrada', 'observacion' => 'cert_calib.pdf'],
            ['id_orden' => 'ORD-120', 'tipo' => 'Correctivo', 'fecha' => '2026-02-28', 'estado' => 'Pendiente', 'observacion' => null]
        ]
    ],
    [
        'nombre' => 'Multímetro Digital',
        'marca' => 'Fluke',
        'modelo' => '87V',
        'serie' => 'FL-44210',
        'codigo' => 'EQ-002',
        'sede' => 'Tesoro',
        'ubicacion'=> 'Toma de muestras',
        'id'=> '2',
        'ordenes' => [
            ['id_orden' => 'ORD-101', 'tipo' => 'Preventivo', 'fecha' => '2026-01-15', 'estado' => 'Cerrada', 'observacion' => 'reporte1.pdf'],
            ['id_orden' => 'ORD-108', 'tipo' => 'Calibración Metrología', 'fecha' => '2026-02-10', 'estado' => 'Cerrada', 'observacion' => 'cert_calib.pdf'],
            ['id_orden' => 'ORD-120', 'tipo' => 'Correctivo', 'fecha' => '2026-02-28', 'estado' => 'Pendiente', 'observacion' => null]
        ]
        
        
    ],
    [
        'nombre' => 'Fuente de Poder DC',
        'marca' => 'GW Instek',
        'modelo' => 'GPS-3030',
        'serie' => 'GW-11029',
        'codigo' => 'EQ-003',
        'sede' => 'Tesoro',
        'ubicacion'=> 'Toma de muestras',
        'id'=> '3',
        'ordenes' => [
            ['id_orden' => 'ORD-101', 'tipo' => 'Preventivo', 'fecha' => '2026-01-15', 'estado' => 'Cerrada', 'observacion' => 'reporte1.pdf'],
            ['id_orden' => 'ORD-108', 'tipo' => 'Calibración Metrología', 'fecha' => '2026-02-10', 'estado' => 'Cerrada', 'observacion' => 'cert_calib.pdf'],
            ['id_orden' => 'ORD-120', 'tipo' => 'Correctivo', 'fecha' => '2026-02-28', 'estado' => 'Pendiente', 'observacion' => null]
        ]
    ],
    [
        'nombre' => 'Generador de Funciones',
        'marca' => 'Keysight',
        'modelo' => '33210A',
        'serie' => 'KS-55678',
        'codigo' => 'EQ-004',
        'sede' => 'Tesoro',
        'ubicacion'=> 'Toma de muestras',
        'id'=> '4',
        'ordenes' => [
            ['id_orden' => 'ORD-101', 'tipo' => 'Preventivo', 'fecha' => '2026-01-15', 'estado' => 'Cerrada', 'observacion' => 'reporte1.pdf'],
            ['id_orden' => 'ORD-108', 'tipo' => 'Calibración Metrología', 'fecha' => '2026-02-10', 'estado' => 'Cerrada', 'observacion' => 'cert_calib.pdf'],
            ['id_orden' => 'ORD-120', 'tipo' => 'Correctivo', 'fecha' => '2026-02-28', 'estado' => 'Pendiente', 'observacion' => null]
        ]
    ],
    [
        'nombre' => 'Analizador de Espectros',
        'marca' => 'Rohde & Schwarz',
        'modelo' => 'FPC1000',
        'serie' => 'RS-77890',
        'codigo' => 'EQ-005',
        'sede' => 'Tesoro',
        'ubicacion'=> 'Toma de muestras',
        'id'=> '5',
        'ordenes' => [
            ['id_orden' => 'ORD-101', 'tipo' => 'Preventivo', 'fecha' => '2026-01-15', 'estado' => 'Cerrada', 'observacion' => 'reporte1.pdf'],
            ['id_orden' => 'ORD-108', 'tipo' => 'Calibración Metrología', 'fecha' => '2026-02-10', 'estado' => 'Cerrada', 'observacion' => 'cert_calib.pdf'],
            ['id_orden' => 'ORD-120', 'tipo' => 'Correctivo', 'fecha' => '2026-02-28', 'estado' => 'Pendiente', 'observacion' => null]
        ]
    ]
];

$lista_tipos_equipos = [
    "Osciloscopio Digital",
    "Multímetro Digital",
    "Fuente de Poder DC",
    "Generador de Funciones",
    "Analizador de Espectros",
    "Pinza Amperimétrica",
    "Termómetro Infrarrojo"
];
$lista_actividades = [
    "Preventivo",
    "Verificación",
    "Calibración",
    "Correctivo",
    "Calificación",
    "Validación"
];

$lista_sedes = [
    "Sede Central",
    "Sede Norte",
    "Sede Sur",
    "Laboratorio de Metrología"
];
$meses= [
    "Enero",
    "Febrero",
    "Marzo",
    "Abril"
];