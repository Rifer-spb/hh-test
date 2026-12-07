<?php
return [
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => '',
        ],
        'jwt' => [
            'key' => ''
        ]
    ],
    'as Cors' => [
        'cors' => [
            'Origin' => [
                'https://xn--80aqnelhdl7e.xn--80aefd3akmtdk.xn--80asehdb'
            ],
        ]
    ]
];
