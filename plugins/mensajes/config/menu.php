<?php
$MENU=[
    "mensajes"=>[
        "roles"=>'',
        "rules"=>'',
        "text"=>__('main', [], 'menu', 'mensajes'),
        "iconmenu"=>"fa fa-envelope",
        "link"=>Koshkil::getLink('admin/mensajes/inbox'),
        "options"=>[
            "inbox"=>["roles"=>'',"rules"=>'',"iconmenu"=>"fa fa-inbox","text"=>__('inbox', [], 'menu', 'mensajes'),"link"=>Koshkil::getLink('/admin/mensajes/inbox')],
            "enviados"=>["roles"=>'',"rules"=>'',"iconmenu"=>"fa fa-envelope-o","text"=>__('sent', [], 'menu', 'mensajes'),"link"=>Koshkil::getLink('/admin/mensajes/enviados')],
            "importantes"=>["roles"=>'',"rules"=>'',"iconmenu"=>"fa fa-certificate","text"=>__('important', [], 'menu', 'mensajes'),"link"=>Koshkil::getLink('/admin/mensajes/importantes')],
            "borradores"=>["roles"=>'',"rules"=>'',"iconmenu"=>"fa fa-inbox","text"=>__('drafts', [], 'menu', 'mensajes'),"link"=>Koshkil::getLink('/admin/mensajes/borradores')],
            "papelera"=>["roles"=>'',"rules"=>'',"iconmenu"=>"fa fa-inbox","text"=>__('trash', [], 'menu', 'mensajes'),"link"=>Koshkil::getLink('/admin/mensajes/papelera')],
        ]
    ],
];