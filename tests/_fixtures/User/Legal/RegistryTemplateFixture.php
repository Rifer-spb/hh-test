<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\RegistryTemplate;

class RegistryTemplateFixture extends \yii\test\ActiveFixture {

    public $modelClass = RegistryTemplate::class;
    public $dataFile = '@tests/_data/User/Legal/registry-template.php';

}