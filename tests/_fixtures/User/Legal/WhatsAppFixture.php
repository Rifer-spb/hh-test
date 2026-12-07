<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\WhatsApp;

class WhatsAppFixture extends \yii\test\ActiveFixture {

    public $modelClass = WhatsApp::class;
    public $dataFile = '@tests/_data/User/Legal/whats-app.php';
}