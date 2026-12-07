<?php

namespace console\bootstrap;

use common\bootstrap\Events\CommonEvents;
use Core\Dispatcher\EventDispatcher;
use Core\Dispatcher\EventDispatcherInterface;
use yii\base\BootstrapInterface;
use yii\di\Container;

class Events implements BootstrapInterface
{
    public function bootstrap($app)
    {
        $container = \Yii::$container;

        $container->setSingleton(EventDispatcherInterface::class, function (Container $container) {
            return new EventDispatcher($container, array_merge_recursive(CommonEvents::getDefault()));
        });
    }
}
