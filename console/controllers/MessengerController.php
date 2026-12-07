<?php

namespace console\controllers;

use yii\console\Controller;
use Console\UseCase\Messenger\CreateNotExistUseCase;

class MessengerController extends Controller
{
    public function __construct(
        $id,
        $module,
        private CreateNotExistUseCase $createNotExistUseCase,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    /*
    public function actionCreateNotExist(): void
    {
        try {
            $this->createNotExistHandler->handle();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }
    */
}
