<?php

use Core\Helper\Helper;
use yii\helpers\ArrayHelper;
use common\components\Jwt\Jwt;
use common\filters\auth\JwtHttpBearerAuth;

$commonMain = require __DIR__ . '/../../common/config/main.php';

$config = ArrayHelper::merge(
    [
        'id' => 'app-client',
        'basePath' => dirname(__DIR__),
        'bootstrap' => [
            'client\bootstrap\SetUp',
        ],
        'controllerNamespace' => 'frontend\controllers',
        'components' => [
            'request' => [
                'class' => 'yii\web\Request',
                'cookieValidationKey' => '',
                'enableCookieValidation' => false,
                'enableCsrfValidation' => false,
                'parsers' => [
                    'application/json' => 'yii\web\JsonParser'
                ]
            ],
            'response' => [
                'class' => 'yii\web\Response',
            ],
            'user' => [
                'identityClass' => 'Core\Entities\User\User',
                'enableAutoLogin' => false,
                'enableSession' => false,
            ],
            'log' => [
                'traceLevel' => YII_DEBUG ? 3 : 0,
                'targets' => [
                    [
                        'class' => 'yii\log\FileTarget',
                        'levels' => ['error', 'warning'],
                    ],
                ],
            ],
            'errorHandler' => [
                'errorAction' => 'site/error',
            ],
            'authManager' => [
                'class' => 'yii\rbac\DbManager',
            ],
            'urlManager' => [
                'enablePrettyUrl' => true,
                'showScriptName' => false,
                'enableStrictParsing' => true,
                'cache' => null,
                'rules' => [
                    'GET user' => 'user/get',
                    '<controller>/<action>' => '<controller>/<action>'
                ]
            ],
            'jwt' => [
                'class' => Jwt::class,
            ],
        ],
        'as Cors' => [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => [],
                'Access-Control-Request-Method' => ['GET', 'POST', 'DELETE', 'PUT', 'PATCH', 'OPTIONS'],
                'Access-Control-Allow-Credentials' => true,
                'Access-Control-Request-Headers' => ['*'],
            ]
        ],
        'as authenticator' => [
            'class' => JwtHttpBearerAuth::class,
            'except' => [
                'site/error',
                'auth/send-code',
                'auth/verify-code',
                'auth/refresh-token',
            ]
        ],
        'params' => ArrayHelper::merge(
            require __DIR__ . '/params.php',
            require __DIR__ . '/params-local.php'
        ),
    ],
    require __DIR__ . '/main-local.php'
);

return ArrayHelper::merge($commonMain, $config);
