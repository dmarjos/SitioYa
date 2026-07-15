<?php
$MENU=[
    "multidomain"=>[
        "roles"=>'',
        "rules"=>'multidominio',
        "text"=>__('main', [], 'menu', 'multidomain'),
        "iconmenu"=>"fa fa-external-link",
        "link"=>Koshkil::getLink('admin/multidomain/index'),
        "options"=>[
            "listado"=>["roles"=>'',"rules"=>'multidominio',"iconmenu"=>"fa fa-id-badge","text"=>__('list', [], 'menu', 'multidomain'),"link"=>Koshkil::getLink('/admin/multidomain/dominios')],
        ]
    ],
];