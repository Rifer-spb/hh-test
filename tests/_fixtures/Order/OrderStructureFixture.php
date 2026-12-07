<?php

namespace Tests\_fixtures\Order;

use App\Entity\Order\Order\Structure\OrderOperation;

class OrderStructureFixture extends \yii\test\ActiveFixture {

    public $modelClass = OrderOperation::class;
    public $dataFile = '@tests/_data/Order/structure.php';

}
