<?php

namespace Tests\_fixtures\Role;

use App\Entity\Role\Role;

class RoleFixture extends \yii\test\ActiveFixture {

    public $modelClass = Role::class;
    public $dataFile = '@tests/_data/Role/roles.php';

}