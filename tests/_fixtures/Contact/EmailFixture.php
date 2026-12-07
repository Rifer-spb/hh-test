<?php

namespace Tests\_fixtures\Contact;

use App\Entity\Contact\Email;

class EmailFixture extends \yii\test\ActiveFixture {

    public $modelClass = Email::class;
    public $dataFile = '@tests/_data/Contact/emails.php';

}