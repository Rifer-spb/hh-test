<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\TelegramGroup;

class TelegramGroupFixture extends \yii\test\ActiveFixture {

    public $modelClass = TelegramGroup::class;
    public $dataFile = '@tests/_data/User/Legal/telegram-group.php';
}