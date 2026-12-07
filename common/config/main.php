<?php

return \yii\helpers\ArrayHelper::merge(
    [
        'id' => 'app-common',
        'basePath' => dirname(__DIR__),
        'bootstrap' => [
            'log',
            'queue',
            'common\bootstrap\SetUp',
            'common\bootstrap\Order'
        ],
        'components' => [
            'queue' => [
                'class' => \yii\queue\db\Queue::class,
                'db' => 'db', // Компонент подключения к БД или его конфиг
                'tableName' => '{{%queue}}', // Имя таблицы
                'channel' => 'default', // Выбранный для очереди канал
                'mutex' => \yii\mutex\MysqlMutex::class, // Мьютекс для синхронизации запросов
            ],
        ],
        'aliases' => [
            '@bower' => '@vendor/bower-asset',
            '@npm'   => '@vendor/npm-asset',
            '@Files' => dirname(dirname(__DIR__)) . '/files',
            '@FileDownload' => dirname(dirname(__DIR__)) . '/files/download',
            '@Orders' => dirname(dirname(__DIR__)) . '/files/orders',
            '@Temp' => dirname(dirname(__DIR__)) . '/files/temp',
            '@TelegramDocuments' => dirname(dirname(__DIR__)) . '/files/telegram/documents',
            '@EmailAttach' => dirname(dirname(__DIR__)) . '/files/emailattach',
            '@PreOrders' => dirname(dirname(__DIR__)) . '/files/pre_orders',
            '@ObjectImages' => dirname(dirname(__DIR__)) . '/public_files/images/objects',
            '@WhatsApp' => dirname(dirname(__DIR__)) . '/files/whatsapp',
            '@Images' => dirname(dirname(__DIR__)) . '/files/images',
            '@Messenger' => dirname(dirname(__DIR__)) . '/files/messenger',
            '@db' => dirname(dirname(__DIR__)) . '/db',
            '@Notaries' => dirname(dirname(__DIR__)) . '/files/notaries',
        ],
        'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
        'params' => yii\helpers\ArrayHelper::merge(
            require __DIR__ . '/params/params.php',
            require __DIR__ . '/params/params-local.php'
        )
    ],
    require __DIR__ . '/main-local.php'
);

