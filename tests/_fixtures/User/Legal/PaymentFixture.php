<?php

namespace Tests\_fixtures\User\Legal;

use App\Entity\User\Legal\Payment;

class PaymentFixture extends \yii\test\ActiveFixture {

    public $modelClass = Payment::class;
    public $dataFile = '@tests/_data/User/Legal/payment.php';
}