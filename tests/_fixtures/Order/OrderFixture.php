<?php

namespace Tests\_fixtures\Order;

use App\Entity\Order\Order\Order;

class OrderFixture extends \yii\test\ActiveFixture {

    public $modelClass = Order::class;
    public $dataFile = '@tests/_data/Order/order.php';
    public $depends = [
        OrderStructureFixture::class,
        OrderReportFixture::class,
        OrderRideFixture::class
    ];
}
