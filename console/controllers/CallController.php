<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use Console\UseCase\Call\CallUseCase;
use Console\UseCase\Call\NotifyUseCase;
use Console\UseCase\Call\SummaryUseCase;
use Console\UseCase\Call\CountMissedUseCase;

class CallController extends Controller
{
    private $_mangoId;

    public function __construct(
        $id,
        $module,
        private CountMissedUseCase $countMissedUseCase,
        private NotifyUseCase $notifyUseCase,
        private CallUseCase $callUseCase,
        private SummaryUseCase $summaryUseCase,
        $config = []
    ) {
        $this->_mangoId = Yii::$app->security->generateRandomString();
        parent::__construct($id, $module, $config);
    }

    public function actionCountMissed(): void
    {
        try {
            $this->countMissedUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionNotify() {
        try {
            $json = json_encode([
                'call_state' => 'Appeared',
                'entry_id' => $this->_mangoId,
                'to' => ['number' => 78124253030],
                'from' => ['number' => 79312311947], //79219990166 //79312311947 //78122335300 //79523788861
                'timestamp' => time()
            ]);
            $this->notifyUseCase->execute(['json' => $json]);
            print $this->_mangoId;
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            print $e->getMessage();
        }
    }

    public function actionUpdate() {
        try {
            $json = json_encode([
                'call_state' => 'Connected',
                'entry_id' => 'flaA2u3DavXHWYtQMa3g9DHt9b1GIg36',
                'to' => ['extension' => 102],
                'timestamp' => time()
            ]);
            $this->callUseCase->execute(['json' => $json]);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            print $e->getMessage();
        }
    }

    public function actionSummary() {
        try {
            $json = json_encode([
                'end_time' => time(),
                'entry_id' => 'flaA2u3DavXHWYtQMa3g9DHt9b1GIg36',
                'entry_result' => 1
            ]);
            $this->summaryUseCase->execute(['json' => $json]);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            print $e->getMessage();
        }
    }
}
