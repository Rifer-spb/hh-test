<?php

namespace Tests\_fixtures\Connection;

use App\Entity\Connection\DoReportAccess;

class DoReportAccessFixture extends \yii\test\ActiveFixture
{
    public $modelClass = DoReportAccess::class;
    public $dataFile = '@tests/_data/Connection/do-report-access.php';
}