<?php

namespace Core\Finders;

use Core\Entities\EntityNotFoundException;
use Core\Entities\Product\ProductPromoCode;

class ProductPromoCodeFinder
{
    public static function getByName(string $name): ProductPromoCode
    {
        if (!$model = ProductPromoCode::findOne(['name' => $name])) {
            throw new EntityNotFoundException('Промокод не найден.');
        }

        return $model;
    }
}
