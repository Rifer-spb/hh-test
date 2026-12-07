<?php

namespace Tests\_fixtures\Connection;

use App\Entity\Connection\RideAccess;

class RideAccessFixture extends \yii\test\ActiveFixture
{
    public $modelClass = RideAccess::class;
    public $dataFile = '@tests/_data/Connection/ride-access.php';
}