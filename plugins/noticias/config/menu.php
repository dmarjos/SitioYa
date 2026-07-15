<?php
$MENU=[
    "noticias"=>[
        "roles"=>'',
        "rules"=>'noticias',
        "text"=>__('main', [], 'menu', 'noticias'),
        "iconmenu"=>"fa fa-newspaper-o",
        "link"=>Koshkil::getLink('admin/noticias/index'),
        "options"=>[
            "categorias"=>["text"=>__('categories', [], 'menu', 'noticias'),"roles"=>""," rules"=>"noticias&categorias","link"=>Koshkil::GetLink('admin/noticias/categorias/listado')],
            "etiquetas"=>["text"=>__('tags', [], 'menu', 'noticias'),"id"=>"etiquetas","roles"=>""," rules"=>"noticias&etiquetas","link"=>Koshkil::GetLink('admin/noticias/etiquetas/listado')],
            "noticias"=>["text"=>__('main', [], 'menu', 'noticias'),"roles"=>""," rules"=>"noticias&administracion_noticias","link"=>Koshkil::GetLink('admin/noticias/listado')],
        ]
    ],
];