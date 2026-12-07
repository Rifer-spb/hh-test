<?php

namespace Tests\_fixtures\Connection;

use App\Entity\Connection\RegistryAccess;

class RegistryAccessFixture extends \yii\test\ActiveFixture
{
    public $modelClass = RegistryAccess::class;
    public $dataFile = '@tests/_data/Connection/registry-access.php';
}