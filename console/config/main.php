<?php

use yii\helpers\ArrayHelper;

$commonMain = require __DIR__ . '/../../common/config/main.php';

$config = ArrayHelper::merge(
    [
        'id' => 'app-console',
        'basePath' => dirname(__DIR__),
        'bootstrap' => [
            'console\bootstrap\Events',
        ],
        'controllerNamespace' => 'console\controllers',
        /*
        'controllerMap' => [
            // ...
            'migrate' => [
                'class' => 'yii\console\controllers\MigrateController',
                'migrationPath' => null,
                'migrationNamespaces' => [
                    'app\migrations',
                    'yii\queue\db\migrations',
                ],
            ],
        ],
        */
        'components' => [
            'log' => [
                'targets' => [
                    // Default
                    [
                        'class' => 'yii\log\FileTarget',
                        'levels' => ['error', 'warning'],
                        'logFile' => '@runtime/logs/app.log',
                        'except' => [
                            'storage', // except storage calls for app.log
                        ],
                    ],
                    // Added for CloudStorage processing
                    [
                        'class' => 'yii\log\FileTarget',
                        'logFile' => '@runtime/logs/storage-' . date('Y-m-d') . '.log',
                        'levels' => ['info', 'warning', 'error'],
                        'categories' => ['storage'],
                        'logVars' => [],
                        'enableRotation' => true,
                        'maxLogFiles' => 10,
                    ],
                ],
            ],
            'authManager' => [
                'class' => 'yii\rbac\DbManager',
            ],
        ],
        'params' => ArrayHelper::merge(
            require __DIR__ . '/params.php',
            require __DIR__ . '/params-local.php',
        ),
    ],
    require __DIR__ . '/main-local.php'
);

return ArrayHelper::merge($commonMain, $config);
