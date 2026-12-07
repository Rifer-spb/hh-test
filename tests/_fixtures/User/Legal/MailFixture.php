<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\Mail;

class MailFixture extends \yii\test\ActiveFixture {

    public $modelClass = Mail::class;
    public $dataFile = '@tests/_data/User/Legal/mail.php';
}