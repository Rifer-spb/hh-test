<?php

namespace Tests\_fixtures\User\Phys;

use App\Entity\User\Phys\Phys;

class PhysFixture extends \yii\test\ActiveFixture {

    public $modelClass = Phys::class;
    public $dataFile = '@tests/_data/User/Phys/phys.php';

    public $depends = [
        RoleAssignmentFixture::class,
    ];
}