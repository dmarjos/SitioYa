<?php
$MENU=[
    "imagenes"=>[
        "roles"=>'',
        "rules"=>'galerias|sliders',
        "text"=>__('main', [], 'menu', 'imagenes'),
        "iconmenu"=>"fa fa-camera",
        "link"=>Koshkil::getLink('admin/imagenes/index'),
        "options"=>[
            "categorias"=>["roles"=>'',"rules"=>'galerias&categorias',"iconmenu"=>"fa fa-object-group","text"=>__('categories', [], 'menu', 'imagenes'),"link"=>Koshkil::getLink('/admin/imagenes/categorias/listado')],
            "galerias"=>["roles"=>'',"rules"=>'galerias',"iconmenu"=>"fa fa-object-group","text"=>__('galleries', [], 'menu', 'imagenes'),"link"=>Koshkil::getLink('/admin/imagenes/galerias/listado')],
            "sliders"=>["roles"=>'',"rules"=>'sliders',"iconmenu"=>"fa fa-photo","text"=>__('sliders', [], 'menu', 'imagenes'),"link"=>Koshkil::getLink('/admin/imagenes/sliders/listado')],
        ]
    ],
];