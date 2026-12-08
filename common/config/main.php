<?php

return \yii\helpers\ArrayHelper::merge(
    [
        'id' => 'app-common',
        'basePath' => dirname(__DIR__),
        'bootstrap' => [
            'log',
            'common\bootstrap\SetUp',
        ],
        'aliases' => [
            '@bower' => '@vendor/bower-asset',
            '@npm'   => '@vendor/npm-asset',
        ],
        'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
        'params' => yii\helpers\ArrayHelper::merge(
            require __DIR__ . '/params/params.php',
            require __DIR__ . '/params/params-local.php'
        )
    ],
    require __DIR__ . '/main-local.php'
);

