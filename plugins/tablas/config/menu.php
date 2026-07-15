<?php
$MENU=[
    "tablas"=>[
        "roles"=>'',
        "rules"=>'tablas',
        "text"=>__('main', [], 'menu', 'tablas'),
        "iconmenu"=>"fa fa-database",
        "link"=>Koshkil::getLink('admin/tablas/index'),
        "options"=>[
            "idiomas"=>["text"=>__('languages', [], 'menu', 'tablas'),"roles"=>""," iconmenu"=>"fa fa-language","rules"=>"idiomas","link"=>Koshkil::GetLink('admin/tablas/idiomas/listado')],
            "paises"=>["text"=>__('countries', [], 'menu', 'tablas'),"roles"=>""," iconmenu"=>"fa fa-globe","rules"=>"paises","link"=>Koshkil::GetLink('admin/tablas/paises/listado')],
        ]
    ],
];