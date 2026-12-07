<?php

namespace console\controllers;

use Console\UseCase\ContactService;
use yii\console\Controller;

class ContactController extends Controller
{
    private ContactService $service;

    public function __construct($id, $module, ContactService $service, $config = [])
    {
        $this->service = $service;
        parent::__construct($id, $module, $config);
    }

    public function actionGenerateCsvByAgent(): void
    {
        try {
            $this->service->generateCSVByAgent();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionClear()
    {
        try {
            $this->service->clear();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }
}
