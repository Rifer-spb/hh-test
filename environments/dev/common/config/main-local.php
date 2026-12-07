<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'mysql:host=mariadb;dbname=ocenka',
            'username' => 'user',
            'password' => 'password',
            'charset' => 'utf8',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@common/mail',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'mailer',
                'port' => 1025,
                //'encryption' => 'tls',
                'username' => 'login',
                'password' => 'password',
            ],
        ],
        'mailSender' => [
            'class' => 'yii\symfonymailer\Mailer',
            'viewPath' => '@common/mail',
            'useFileTransport' => false,
            'transport' => [
                'scheme' => 'smtp',
                'host' => 'mailer',
                'port' => 1025,
                'username' => 'login',
                'password' => 'password',
                //'encryption' => 'tls',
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