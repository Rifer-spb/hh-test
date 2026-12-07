<?php

namespace console\controllers;

use yii\console\Controller;
use Console\UseCase\User\ClearManagerAuthTokensUseCase;

class UserController extends Controller
{
    public function __construct(
        $id,
        $module,
        private ClearManagerAuthTokensUseCase $clearManagerAuthTokensUseCase,
        $config = []
    ) {

        parent::__construct($id, $module, $config);
    }

    public function actionClearManagerAuthTokens()
    {
        try {
            $this->clearManagerAuthTokensUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }
}
