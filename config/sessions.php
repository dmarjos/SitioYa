<?php
$CONFIG=[
    'Sessions'=>[
        'handler' => [
            'engine' => 'DatabaseSession'
        ],
        'defaults' => 'database',
        "cookie"=>"dev_cookie_service",
        'timeout'  => 2040,  // 600 : 10 hours
        'cookieTimeout' => 14400 + 600, // 10d + 10h to always expire overnight.
    ]
];