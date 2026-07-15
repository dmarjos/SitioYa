<?php 
$PERMISSIONS=[
    'rules'=>[
        'noticias'=>[
            'name'=>'Acceso a noticias',
            'attributes'=>15
        ],
        'administracion_noticias'=>[
            'name'=>'Administraci&oacute;n de noticias',
            'attributes'=>15
        ],
        'categorias'=>[
            'name'=>'Categor&iacute;as de noticias',
            'attributes'=>15
        ],
        'etiquetas'=>[
            'name'=>'Etiquetas de noticias',
            'attributes'=>15
        ],
    ],
    'roles'=>[
        'Sistema de Noticias'=>0,
        'ABM Noticias'=>0,
        'Tablas Noticias'=>0,
    ],
    'rules_roles'=>[
        'Sistema de Noticias'=>[
            'noticias'=>8,
            'administracion_noticias'=>15,
            'categorias'=>15,
            'etiquetas'=>15,
        ],
        'ABM Noticias'=>[
            'noticias'=>8,
            'administracion_noticias'=>15,
        ],
        'Tablas Noticias'=>[
            'noticias'=>8,
            'categorias'=>15,
            'etiquetas'=>15,
        ],
    ],
];
