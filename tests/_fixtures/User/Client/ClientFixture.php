<?php

namespace Tests\_fixtures\User\Client;

use App\Entity\Client\Client\Client;

class ClientFixture extends \yii\test\ActiveFixture {

    public $modelClass = Client::class;
    public $dataFile = '@tests/_data/User/Client/client.php';

    public $depends = [
        RoleAssignmentFixture::class,
    ];
}
