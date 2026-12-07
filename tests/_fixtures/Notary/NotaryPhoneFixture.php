<?php

namespace Tests\_fixtures\Notary;

use App\Entity\Notary\Phone;

class NotaryPhoneFixture extends \yii\test\ActiveFixture {

    public $modelClass = Phone::class;
    public $dataFile = '@tests/_data/Notary/phones.php';

}