<?php

namespace Core\Entities\Order;

use Core\Entities\AbstractEntity;

/**
 * @property int $id
 * @property null|float $min_sum_sale_price
 */
class OrderPromo extends AbstractEntity
{
    public static function tableName(): string
    {
        return '{{%order_promo}}';
    }
}
