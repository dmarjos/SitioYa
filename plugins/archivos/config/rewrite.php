<?php
$RULES=[
    ["rule"=>'^admin/archivos/descarga/([0-9]*)$',"target"=>'/admin/archivos/manager/download/$1',"flags"=>'L,NC'],
    ["rule"=>'^admin/archivos/categorias/nueva$',"target"=>'/admin/archivos/categorias/editar',"flags"=>'L,NC'],
    ["rule"=>'^admin/archivos/(editar|listado)/([0-9]*)$',"target"=>'/admin/archivos/manager/$1/$2',"flags"=>'L,NC'],
    ["rule"=>'^admin/archivos/(editar|listado)$',"target"=>'/admin/archivos/manager/$1',"flags"=>'L,NC'],
];