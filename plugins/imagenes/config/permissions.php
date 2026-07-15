<?php 
$PERMISSIONS=[
    'rules'=>[
        'galerias'=>[
            'name'=>"Galer&iacute;as de Im&aacute;genes",
            'attributes'=>15
        ],
        'sliders'=>[
            'name'=>"Sliders",
            'attributes'=>15
        ]
    ],
    'roles'=>[
        'Administrar Galerias'=>0,
        'Administrar Sliders'=>0,
    ],
    'rules_roles'=>[
        'Administrar Galerias'=>[
            'galerias'=>15,
        ],
        'Administrar Sliders'=>[
            'sliders'=>15,
        ],
    ],
    'control_list'=>[
        ["rule"=>'^admin/imagenes/categorias/listado$',"requires"=>'galerias&categorias'],
        ["rule"=>'^admin/imagenes/categorias/nueva$',"requires"=>'galerias&categorias.add'],
        ["rule"=>'^admin/imagenes/categorias/editar/([0-9]*)$',"requires"=>'galerias&categorias.edit'],
        ["rule"=>'^admin/imagenes/galerias/listado$',"requires"=>'galerias'],
        ["rule"=>'^admin/imagenes/galerias/nueva$',"requires"=>'galerias.add'],
        ["rule"=>'^admin/imagenes/galerias/editar/([0-9]*)$',"requires"=>'galerias.edit'],
        ["rule"=>'^admin/imagenes/sliders/listado$',"requires"=>'sliders'],
        ["rule"=>'^admin/imagenes/sliders/nuevo$',"requires"=>'sliders.add'],
        ["rule"=>'^admin/imagenes/sliders/editar/([0-9]*)$',"requires"=>'sliders.edit'],
    ]
];
