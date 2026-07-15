<?php
$DEFAULTS = [
    'max_filesize' => [
        "label" => "Tama&ntilde;o M&aacute;ximo Archivo", 
        "value" => "10",
        "width" => "2",
        "range" => [
            "step" => 0.1,
            "min" => 0.1,
            "max" => 30,
        ],
        "valid"=>"[0-9\.]{1,4}",
        "sublabel" => "mb"
    ],
];