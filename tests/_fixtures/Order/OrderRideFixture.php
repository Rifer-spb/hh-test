<?php

namespace Tests\_fixtures\Order;

use App\Entity\Order\Ride\OrderRide;

class OrderRideFixture extends \yii\test\ActiveFixture {

    public $modelClass = OrderRide::class;
    public $dataFile = '@tests/_data/Order/ride.php';

}
