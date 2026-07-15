<?php
$RULES=[
    ["rule"=>'^admin/imagenes/categorias/nueva/([0-9]*)$',"target"=>'/admin/imagenes/categorias/editar?parent=$1',"flags"=>'L,NC'],
    ["rule"=>'^admin/imagenes/categorias/nueva$',"target"=>'/admin/imagenes/categorias/editar',"flags"=>'L,NC'],
    ["rule"=>'^admin/imagenes/galerias/nueva$',"target"=>'/admin/imagenes/galerias/editar',"flags"=>'L,NC'],
    ["rule"=>'^admin/archivos/sliders/nuevo$',"target"=>'/admin/imagenes/sliders/editar',"flags"=>'L,NC'],
];