<?php

namespace Core\Entities\Delivery;

use Core\Entities\AbstractEntity;

/**
 * @property int $id
 * @property string $name
 * @property float $price
 */
class Delivery extends AbstractEntity
{
    public static function tableName(): string
    {
        return '{{%deliveries}}';
    }

    public function isExpress(): bool
    {
        return $this->id == 3;
    }
}
