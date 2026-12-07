<?php

namespace console\controllers;

use Console\UseCase\Order\ArchiveUseCase;
use Console\UseCase\Order\CheckClientDownloadSignAndZipUseCase;
use Console\UseCase\Order\CheckOrdersShareFilesUseCase;
use Console\UseCase\Order\CheckRideBefore15minUseCase;
use Console\UseCase\Order\CheckRidesSendTimeUseCase;
use Console\UseCase\Order\CheckStopedReportsUseCase;
use Console\UseCase\Order\CheckTomorrowNoPaidReportsUseCase;
use Console\UseCase\Order\CurrentArchiveUseCase;
use Console\UseCase\Order\DbBackupUseCase;
use Console\UseCase\Order\CopyOrdersFromCloudUseCase;
use Console\UseCase\Order\SyncReportsFromJsonUseCase;
use yii\console\Controller;
use yii\web\BadRequestHttpException;
use yii\helpers\Console;
use yii\console\ExitCode;

class OrderController extends Controller
{
    public $folderName;
    public $year;

    public function __construct(
        $id,
        $module,
        private CheckClientDownloadSignAndZipUseCase $checkClientDownloadSignAndZipUseCase,
        private CheckRidesSendTimeUseCase $checkRidesSendTimeUseCase,
        private ArchiveUseCase $archiveUseCase,
        private CheckStopedReportsUseCase $checkStopedReportsUseCase,
        private CheckTomorrowNoPaidReportsUseCase $checkTomorrowNoPaidReportsUseCase,
        private CheckRideBefore15minUseCase $checkRideBefore15minUseCase,
        private CheckOrdersShareFilesUseCase $checkOrdersShareFilesUseCase,
        private CurrentArchiveUseCase $currentArchiveUseCase,
        private DbBackupUseCase $dbBackupUseCase,
        private CopyOrdersFromCloudUseCase $copyOrdersFromCloudUseCase,
        private SyncReportsFromJsonUseCase $syncReportsFromJsonUseCase,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function options($actionID): array
    {
        return ['folderName', 'year'];
    }

    public function actionCheckClientDownloadSignAndZip()
    {
        try {
            $this->checkClientDownloadSignAndZipUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionCheckRidesSendTime()
    {
        try {
            $this->checkRidesSendTimeUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionArchive($orderNumber = null)
    {
        try {
            $this->archiveUseCase->execute($orderNumber);
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionCheckStopedReports()
    {
        try {
            $this->checkStopedReportsUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionCheckTomorrowNoPaidReports()
    {
        try {
            $this->checkTomorrowNoPaidReportsUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionCheckRideBefore15min()
    {
        try {
            $this->checkRideBefore15minUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionCheckOrdersShareFiles()
    {
        try {
            $this->checkOrdersShareFilesUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionCurrentArchive()
    {
        try {
            $this->currentArchiveUseCase->execute();
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionDbBackup()
    {
        if(!$this->folderName) {
            throw new BadRequestHttpException('Param folderName not found');
        }
        try {
            $this->dbBackupUseCase->execute($this->folderName);
        } catch (\Exception $e) {
            \Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionCopyOrdersFromCloud($year, $currentArchieved=0)
    {
        try {
           $this->stdout("Started: " . date('m/d/Y h:i:s') . ".\n", Console::FG_GREEN);

            // Если год не передан, используем текущий
            $currentYear = $year ?? date('Y');
            $suff = "";
            $this->stdout("Filtering for year: $currentYear\n", Console::FG_YELLOW);
            if ($currentArchieved == 0) {
                $this->stdout("Только глубокие архивы\n", Console::FG_YELLOW);
                $suff = '';
            }
            elseif ($currentArchieved == 1) {
                $this->stdout("Только текущие архивы\n", Console::FG_YELLOW);
                $suff = '_current';
            }
            elseif ($currentArchieved == 2) {
                $this->stdout("Текущие и глубокие архивы\n", Console::FG_YELLOW);
                $suff = '_all';
            }

            $result = $this->copyOrdersFromCloudUseCase->execute($currentYear, $currentArchieved);

            $baseDir = \Yii::getAlias('@console/downloads');
            $logDir = $baseDir . DIRECTORY_SEPARATOR . 'logs';

            if (!is_dir($logDir)) {
                mkdir($logDir, 0775, true);
            }

            $date = date('Y-m-d');
            $time = date('H-i-s');

            // Используем год в имени файла

                // $logFile = $logDir . DIRECTORY_SEPARATOR . "download_{$date}_{$time}.json";
                // $logFile = $logDir . DIRECTORY_SEPARATOR . "download_{$date}.json";
            $logFile = $logDir . DIRECTORY_SEPARATOR . "download_{$currentYear}";
            $logFile .= $suff;
            $logFile .= '.json';
            $jsonContent = json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            file_put_contents($logFile, $jsonContent);

            $this->stdout("Лог сохранен в: $logFile\n", Console::FG_CYAN);

            $this->stdout("Finished: " . date('m/d/Y h:i:s') . ".\n", Console::FG_GREEN);
            $this->stdout("Успешно обработано заказов: " . count($result) . ".\n", Console::FG_GREEN);
            return ExitCode::OK;

        } catch (\Aws\S3\Exception\S3Exception $e) {
            $this->stderr("Ошибка AWS: " . $e->getAwsErrorMessage() . "\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        } catch (\Throwable $e) {
            $this->stderr("Критическая ошибка: " . $e->getMessage() . "\n", Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    public function actionSyncOrdersFromJson()
    {
        $baseDir = \Yii::getAlias('@console/downloads');
        $logDir = $baseDir . DIRECTORY_SEPARATOR . 'logs';
        $log = "download_2026-10-15.json";
        $result = $this->syncReportsFromJsonUseCase->execute("{$logDir}/{$log}", $baseDir );
    }

}
