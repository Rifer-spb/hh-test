<?php

namespace common\bootstrap;

use Yii;
use Core\Auth\JwtService;
use yii\base\BootstrapInterface;

class SetUp implements BootstrapInterface
{
    public function bootstrap($app) : void
    {
        $container = Yii::$container;
        $params = Yii::$app->params;
        $components = Yii::$app->components;

        $container->setSingleton(JwtService::class, function () use ($params) {
            return new JwtService(
                $params['jwt']['issuer'],
                $params['jwt']['audience'],
                $params['jwt']['id'],
                $params['jwt']['expire']
            );
        });
    }
}
