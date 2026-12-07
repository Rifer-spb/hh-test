<?php

namespace Tests\_fixtures\PreOrder;

use App\Entity\PreOrder\PreOrder\PreOrder;

class PreOrderFixture extends \yii\test\ActiveFixture {

    public $modelClass = PreOrder::class;
    public $dataFile = '@tests/_data/PreOrder/pre-order.php';

}
