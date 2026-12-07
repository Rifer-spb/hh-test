<?php

namespace Tests\_fixtures\User\Client;

use App\Entity\User\RoleAssignment;
use Tests\_fixtures\Role\RoleFixture;

class RoleAssignmentFixture extends \yii\test\ActiveFixture {

    public $modelClass = RoleAssignment::class;
    public $dataFile = '@tests/_data/User/Client/role-assignments.php';

    public $depends = [
        RoleFixture::class,
    ];
}