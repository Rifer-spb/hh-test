<?php

namespace Core\Finders;

use Core\Entities\Order\OrderPromo;

class OrderPromoFinder
{
    public static function getParams(): OrderPromo
    {
        return OrderPromo::findOne(['id' => 1]);
    }
}
