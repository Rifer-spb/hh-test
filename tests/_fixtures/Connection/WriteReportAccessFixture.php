<?php

namespace Tests\_fixtures\Connection;

use App\Entity\Connection\WriteReportAccess;

class WriteReportAccessFixture extends \yii\test\ActiveFixture
{
    public $modelClass = WriteReportAccess::class;
    public $dataFile = '@tests/_data/Connection/do-report-access.php';
}