<?php 
$CONFIG=[
    'Session'=>[
        'Userhandler'=>'usuario'
    ],
    "Http"=>[
        "Ssl"=>[
            'Force'=>false
        ]
    ],
    'System'=>[
        'DefaultController'=>'admin',
        'Text'=>[
            'MaxLength'=>400
        ]
    ],
    'Log'=>[
        'MaxSize' => '1M',
        'KeepHistory' => true,
        'MaxHistory' => 2,
    ],
    'Debug'=>[
        'Rewrite'=>0,
        'Level'=>0,
        'Javascript'=>false
    ],
    'Templates'=>[
        'Theme'=>'inspinia'
    ],
    'Error'=>[
        'Reporting'=>E_ALL &~ (E_NOTICE+E_STRICT+E_DEPRECATED)
    ],
    'Web'=>[
        'SiteName'=>'SitioYa'
    ]
];