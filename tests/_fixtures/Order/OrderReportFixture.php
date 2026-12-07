<?php

namespace Tests\_fixtures\Order;

use App\Entity\Order\Report\OrderReport;

class OrderReportFixture extends \yii\test\ActiveFixture {

    public $modelClass = OrderReport::class;
    public $dataFile = '@tests/_data/Order/report.php';

}
