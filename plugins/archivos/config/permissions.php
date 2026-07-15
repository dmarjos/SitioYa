<?php 
$PERMISSIONS=[
    'rules'=>[
        'filesystem'=>[
            'name'=>"Sistema de Archivos",
            'attributes'=>15
        ],
        'categorias'=>[
            'name'=>"Categor&iacute;as",
            'attributes'=>15
        ]
    ],
    'roles'=>[
        'Administrar Archivos'=>0,
        'Recibir Archivos'=>0,
    ],
    'rules_roles'=>[
        'Administrar Archivos'=>[
            'filesystem'=>15,
            'categorias'=>15,
        ],
        'Recibir Archivos'=>[
            'filesystem'=>15,
        ],
    ],
    'control_list'=>[
        ["rule"=>'^admin/archivos/categorias/nueva$',"requires"=>'filesystem&categorias.add'],
        ["rule"=>'^admin/archivos/categorias/editar$',"requires"=>'filesystem&categorias.add'],
        ["rule"=>'^admin/archivos/editar/([0-9]*)$',"requires"=>'filesystem&categorias.edit'],
        ["rule"=>'^admin/archivos/(editar|listado)$',"requires"=>'filesystem'],
    ]
];
