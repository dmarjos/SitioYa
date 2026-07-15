<?php 
$PERMISSIONS=[
    'rules'=>[
        'stock'=>[
            'name'=>'Acceso a Stock',
            'attributes'=>15
        ],
        'agrupaciones'=>[
            'name'=>'Agrupaciones de productos',
            'attributes'=>15
        ],
        'accesorios'=>[
            'name'=>'Accesorios de productos',
            'attributes'=>15
        ],
        'categorias'=>[
            'name'=>'Categor&iacute;as',
            'attributes'=>15
        ],
        'productos'=>[
            'name'=>'Administración de productos',
            'attributes'=>15
        ],
    ],
    'roles'=>[
        'Sistema de Stock'=>0,
        'ABM Productos'=>0,
        'Tablas Stock'=>0,
    ],
    'rules_roles'=>[
        'Sistema de Stock'=>[
            'stock'=>8,
            'productos'=>15,
            'categorias'=>15,
            'agrupaciones'=>15,
            'accesorios'=>15,
        ],
        'ABM Productos'=>[
            'stock'=>8,
            'productos'=>15,
        ],
        'Tablas Stock'=>[
            'stock'=>8,
            'categorias'=>15,
            'agrupaciones'=>15,
            'accesorios'=>15,
        ],
    ],
];
