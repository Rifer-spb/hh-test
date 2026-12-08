<?php

namespace shop\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\AccessControl;
use Core\Entities\User\Client;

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
                    'roles' => ['user'],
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

    protected function getUser(): Client
    {
        return Client::findOne($this->getUserId());
    }
}
