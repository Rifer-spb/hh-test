<?php

namespace Tests\_fixtures\Connection;

use App\Entity\Connection\Connection;
use Tests\_fixtures\User\Legal\LegalFixture;
use Tests\_fixtures\User\Phys\PhysFixture;

class ConnectionFixture extends \yii\test\ActiveFixture
{
    public $modelClass = Connection::class;
    public $dataFile = '@tests/_data/Connection/connection.php';
    public $depends = [
        LegalFixture::class,
        PhysFixture::class,
        DoReportAccessFixture::class,
        WriteReportAccessFixture::class,
        RideAccessFixture::class,
        RegistryAccessFixture::class,
        CallAccessFixture::class
    ];
}