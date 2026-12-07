<?php

namespace console\controllers;

use yii\console\Controller;
use Console\UseCase\Mail\CheckInBoxUseCase;

class EmailServiceController extends Controller
{
    public function __construct(
        $id,
        $module,
        private CheckInBoxUseCase $checkInBoxUseCase,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionCheckInbox()
    {
        try {
            $this->checkInBoxUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }
}
