<?php

namespace client\bootstrap;

use Client\Listener\Messenger\MessengerAddedMessageListener;
use common\bootstrap\Events\CommonEvents;
use Core\Dispatcher\EventDispatcher;
use Core\Dispatcher\EventDispatcherInterface;
use Core\Listener\Auth\AuthSmsPhoneCodeCreatedListener;
use Core\Listener\PreOrder\PreOrderSentModerateListener;
use Core\Model\Auth\PhoneCode\Event\AuthSmsPhoneCodeCreatedEvent;
use Core\Model\Messenger\Event\AddedMessageMessengerEvent;
use Core\Model\PreOrder\Event\PreOrderSentModerateEvent;
use yii\base\BootstrapInterface;
use Core\Model\Order\OrderOperationUpdatedDispatcherInterface;
use Client\Model\Order\Structure\ClientOrderOperationUpdatedDispatcher;
use yii\di\Container;

class SetUp implements BootstrapInterface
{
    public function bootstrap($app) : void
    {
        $container = \Yii::$container;
        $definitions = $container->getDefinitions();

        if (isset($definitions[OrderOperationUpdatedDispatcherInterface::class])) {
            unset($definitions[OrderOperationUpdatedDispatcherInterface::class]);
        }
        $container->setSingleton(OrderOperationUpdatedDispatcherInterface::class,ClientOrderOperationUpdatedDispatcher::class);

        $container->setSingleton(EventDispatcherInterface::class, function (Container $container) {
            return new EventDispatcher($container, array_merge_recursive(CommonEvents::getDefault(), [
                AuthSmsPhoneCodeCreatedEvent::class => [AuthSmsPhoneCodeCreatedListener::class],
                AddedMessageMessengerEvent::class => [MessengerAddedMessageListener::class],
                PreOrderSentModerateEvent::class => [PreOrderSentModerateListener::class]
            ]));
        });
    }
}