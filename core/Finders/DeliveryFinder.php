<?php

namespace Core\Finders;

use Core\Entities\Category\Category;
use Core\Entities\Delivery\Delivery;

class DeliveryFinder
{
    /**
     * @return Category[]
     */
    public static function getAll(): array
    {
        return Delivery::find()->all();
    }
}
