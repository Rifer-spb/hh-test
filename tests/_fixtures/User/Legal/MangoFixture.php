<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\Mango;

class MangoFixture extends \yii\test\ActiveFixture {

    public $modelClass = Mango::class;
    public $dataFile = '@tests/_data/User/Legal/mango.php';
}