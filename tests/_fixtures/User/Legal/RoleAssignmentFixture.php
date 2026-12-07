<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\RoleAssignment;
use Tests\_fixtures\Role\RoleFixture;

class RoleAssignmentFixture extends \yii\test\ActiveFixture {

    public $modelClass = RoleAssignment::class;
    public $dataFile = '@tests/_data/User/Legal/role-assignments.php';

    public $depends = [
        RoleFixture::class,
    ];
}