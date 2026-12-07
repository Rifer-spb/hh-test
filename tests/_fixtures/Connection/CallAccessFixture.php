<?php

namespace Tests\_fixtures\Connection;

use App\Entity\Connection\CallAccess;

class CallAccessFixture extends \yii\test\ActiveFixture
{
    public $modelClass = CallAccess::class;
    public $dataFile = '@tests/_data/Connection/call-access.php';
}