<?php

namespace Tests\_fixtures\Notary;

use App\Entity\Notary\Email;

class NotaryEmailFixture extends \yii\test\ActiveFixture {

    public $modelClass = Email::class;
    public $dataFile = '@tests/_data/Notary/emails.php';

}