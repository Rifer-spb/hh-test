<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\LegalProfile;

class DataFixture extends \yii\test\ActiveFixture {

    public $modelClass = LegalProfile::class;
    public $dataFile = '@tests/_data/User/Legal/data.php';
}
