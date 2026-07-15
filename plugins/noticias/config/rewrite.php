<?php
$RULES=[
    ["rule"=>'^admin/noticias/categorias/nueva/([0-9]*)$',"target"=>'/admin/noticias/categorias/editar?parent=$1',"flags"=>'L,NC'],
    ["rule"=>'^admin/noticias/categorias/nueva$',"target"=>'/admin/noticias/categorias/editar',"flags"=>'L,NC'],
    ["rule"=>'^admin/noticias/editar/([0-9]*)$',"target"=>'/admin/noticias/manager/editar/$1',"flags"=>'L,NC'],
    ["rule"=>'^admin/noticias/(listado|editar)$',"target"=>'/admin/noticias/manager/$1',"flags"=>'L,NC'],
];