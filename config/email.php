<?php 
$CONFIG=[
    'Email' => [
        'Smtp'=>[
            'host'=>'',        # Hostname of SMTP Server
            'port'=>'',        # Port for SMTP server
            'secure'=>'',      # Wether the connection uses TLS or not
            'username'=>'',    # Username
            'password'=>'',    # Password
        ],
        'Options' => [
            'Sender' => [      # The emails will be sent on behalf of
                'name' => '',  
                'address' => '',  
            ],
            'useRealAddress' => true,  # Wether the emails will be actally sent to the indicated email address, or a fake email address
            'sendTo' => [
                'name' => '',
                'address' => '',
            ],
        ]
    ],
];