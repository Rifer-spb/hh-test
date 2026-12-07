<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host=localhost;dbname=',
            'username' => '',
            'password' => '',
            'charset' => 'utf8',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@common/mail',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => '',
                'port' => 25,
                'encryption' => 'tls',
                'username' => '',
                'password' => '',
            ],
        ],
        'mailSender' => [
            'class' => 'yii\symfonymailer\Mailer',
            'viewPath' => '@common/mail',
            'useFileTransport' => false,
            'transport' => [
                'scheme' => 'smtp',
                'host' => '',
                'port' => 25,
                'username' => '',
                'password' => '',
                'encryption' => 'tls',
            ],
        ],
        's3' => [
            'class' => 'chemezov\yii2\yandex\cloud\Service',
            'credentials' => [ // Aws\Credentials\CredentialsInterface|array|callable
                'key' => '',
                'secret' => '',
            ],
            'defaultBucket' => '',
            //'suppress_php_deprecation_warning' => true
        ],
    ],
];
