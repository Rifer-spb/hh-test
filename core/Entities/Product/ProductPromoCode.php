<?php

namespace Core\Entities\Product;

use Core\Entities\AbstractEntity;

/**
 * @property int $id
 * @property string $name
 * @property string $value
 * @property string $expired_at
 * @property float $min_price
 */
class ProductPromoCode extends AbstractEntity
{
    public static function tableName(): string
    {
        return '{{%product_promocodes}}';
    }

    public function isExpired(): bool
    {
        $today = new \DateTimeImmutable('today');
        $expiredAt = new \DateTimeImmutable($this->expired_at);

        return $expiredAt < $today;
    }
}
