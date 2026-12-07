<?php

namespace client\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\AccessControl;
use Core\Model\User\Client\Client;

class MainController extends Controller
{
    public function behaviors() : array
    {
        $behaviors = parent::behaviors();
        $behaviors['access'] = [
            'class' => AccessControl::class,
            'rules' => [
                [
                    'allow' => true,
                    'roles' => ['client'],
                ],
            ],
        ];
        return $behaviors;
    }

    public function beforeAction($action)
    {
        $request = Yii::$app->request;
        if (!$request->isAjax) {
            return $this->runAction('site/error');
        }
        return parent::beforeAction($action);
    }

    protected function getUserId(): int
    {
        return Yii::$app->user->id;
    }

    protected function getClient(): Client
    {
        return Client::findOne($this->getUserId());
    }
}
