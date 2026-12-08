<?php

namespace Core\Helpers;

class PriceHelper
{
    public static function getDiscountPrice(float $price, int $discount): float
    {
        if ($discount <= 0) {
            return $price;
        }

        return $price - ($price * ($discount / 100));
    }
}
