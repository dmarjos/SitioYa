<?php
$MENU=[
    "productos"=>[
        "roles"=>'',
        "rules"=>'stock',
        "text"=>__('main', [], 'menu', 'stock'),
        "iconmenu"=>"fa fa-industry",
        "link"=>Koshkil::getLink('admin/stock/index'),
        "options"=>[
            "categorias"=>["text"=>__('product_categories', [], 'menu', 'stock'),"roles"=>""," rules"=>"stock&categorias","link"=>Koshkil::GetLink('admin/stock/categorias/listado')],
            "agrupaciones"=>["text"=>__('product_groupings', [], 'menu', 'stock'),"roles"=>""," rules"=>"stock&agrupaciones","link"=>Koshkil::GetLink('admin/stock/agrupaciones/listado')],
            "productos"=>["text"=>__('products', [], 'menu', 'stock'),"roles"=>""," rules"=>"stock&productos","link"=>Koshkil::GetLink('admin/stock/productos/listado')],
        ]
    ],
];