<?php
$MENU=[
    "archivos"=>[
        "roles"=>'',
        "rules"=>'filesystem',
        "text"=>__('main', [], 'menu', 'archivos'),
        "iconmenu"=>"fa fa-download",
        "link"=>Koshkil::getLink('admin/archivos/index'),
        "options"=>[
            "categorias"=>["roles"=>'',"rules"=>'filesystem&categorias',"iconmenu"=>"fa fa-list","text"=>__('categories', [], 'menu', 'archivos'),"link"=>Koshkil::getLink('/admin/archivos/categorias/listado')],
            "listado"=>["roles"=>'',"rules"=>'filesystem',"iconmenu"=>"fa fa-file","text"=>__('assigned_files', [], 'menu', 'archivos'),"link"=>Koshkil::getLink('/admin/archivos/listado')],
        ]
    ],
];