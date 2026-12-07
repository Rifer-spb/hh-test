<?php

namespace Tests\_fixtures\Contact;

use App\Entity\Contact\Phone;

class PhoneFixture extends \yii\test\ActiveFixture {

    public $modelClass = Phone::class;
    public $dataFile = '@tests/_data/Contact/phones.php';

}