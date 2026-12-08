<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'pgsql:host=postgres;dbname=ocenka',
            'username' => 'user',
            'password' => 'password',
            'charset' => 'utf8',
        ],
    ],
];
