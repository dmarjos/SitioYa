<?php
$DEFAULTS = [
    'max_filesize' => [
        "label" => "Tama&ntilde;o M&aacute;ximo Archivo", 
        "value" => "10",
        "width" => "2",
        "range" => [
            "max" => 10,
            "step" => 0.1,
            "min" => 0.1,
        ],
        "valid"=>"[0-9\.]{1,4}",
        "sublabel" => "mb"
    ],
    'mobile_filesize' => [
        "label" => "Tama&ntilde;o Archivo Mobile", 
        "value" => "1",
        "width" => "2",
        "range" => [
            "max" => 1,
            "step" => 0.1,
            "min" => 0.1,
        ],
        "valid"=>"[0-9\.]{1,3}",
        "sublabel" => "mb"
    ],
    'max_width' => [
        "label" => "Ancho M&aacute;ximo Imagen", 
        "value" => '',
        "width" => "2",
        "valid"=>"[0-9]{1,4}",
        "sublabel" => "px"
    ],
    'max_height' => [
        "label" => "Alto M&aacute;ximo Imagen", 
        "value" => '',
        "width" => "2",
        "valid"=>"[0-9]{1,4}",
        "sublabel" => "px"
    ],
];