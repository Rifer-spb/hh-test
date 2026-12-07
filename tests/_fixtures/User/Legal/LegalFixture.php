<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\Legal;

class LegalFixture extends \yii\test\ActiveFixture {

    public $modelClass = Legal::class;
    public $dataFile = '@tests/_data/User/Legal/legal.php';

    public $depends = [
        RoleAssignmentFixture::class,
        DataFixture::class,
        MailFixture::class,
        MangoFixture::class,
        PaymentFixture::class,
        RegistryTemplateFixture::class,
        WhatsAppFixture::class,
        TelegramGroupFixture::class
    ];
}