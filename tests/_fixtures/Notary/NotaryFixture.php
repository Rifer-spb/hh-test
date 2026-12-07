<?php

namespace Tests\_fixtures\Notary;

use App\Entity\Notary\Profile;

class NotaryFixture extends \yii\test\ActiveFixture {

    public $modelClass = Profile::class;
    public $dataFile = '@tests/_data/Notary/notaries.php';

    public $depends = [
        NotaryPhoneFixture::class,
        NotaryEmailFixture::class,
    ];

}