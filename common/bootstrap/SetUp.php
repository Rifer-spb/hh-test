<?php

namespace common\bootstrap;

use Yii;
use yii\base\BootstrapInterface;
use Core\Infrastructure\Jwt;

class SetUp implements BootstrapInterface
{
    public function bootstrap($app) : void
    {
        $container = Yii::$container;
        $params = Yii::$app->params;
        $components = Yii::$app->components;

        $container->setSingleton(Jwt::class, function () use ($params) {
            return new Jwt(
                $params['jwt']['issuer'],
                $params['jwt']['audience'],
                $params['jwt']['id'],
                $params['jwt']['expire']
            );
        });
    }
}
