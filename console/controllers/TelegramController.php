<?php

namespace console\controllers;

use Console\UseCase\Telegram\CheckDocumentUseCase;
use Console\UseCase\Telegram\NotifyReportOnModifyUseCase;
use yii\console\Controller;

class TelegramController extends Controller
{

    public function __construct(
        $id,
        $module,
        private CheckDocumentUseCase $checkDocumentUseCase,
        private NotifyReportOnModifyUseCase $notifyReportOnModifyUseCase,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionCheckDocuments()
    {
        try {
            $this->checkDocumentUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionNotifyReportOnModify()
    {
        try {
            $this->notifyReportOnModifyUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }
}
