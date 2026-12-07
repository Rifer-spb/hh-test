<?php

return [
    'components' => [
        'db' => [
            'dsn' => 'mysql:host=mariadb;dbname=ocenka_test',
        ]
    ],
    'aliases' => [
        '@Tests' => dirname(dirname(__DIR__)) . '/tests',
        '@WhatsApp' => dirname(dirname(__DIR__)) . '/files_test/whatsapp',
        '@Orders' => dirname(dirname(__DIR__)) . '/files_test/orders',
        '@Files' => dirname(dirname(__DIR__)) . '/files_test',
        '@PreOrders' => dirname(dirname(__DIR__)) . '/files_test/pre_orders',
    ]
];
