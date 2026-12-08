<?php

namespace Core\Entities\Product;

use Core\Entities\AbstractEntity;
use Core\Entities\Category\Category;
use Core\Entities\User\Legal;
use Core\Helpers\PriceHelper;
use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property int $legal_id
 * @property string $name
 * @property string $price
 *
 * @property Legal $legal
 * @property Category[] $categories
 */
class Product extends AbstractEntity
{
    public static function tableName(): string
    {
        return '{{%products}}';
    }

    public function getDiscount(): float
    {
        $maxDiscount = 0;
        $today = new \DateTimeImmutable('today');

        $checkDiscount = function ($discount) use ($today) {
            $begin = new \DateTimeImmutable($discount->begin_at);
            $end = new \DateTimeImmutable($discount->end_at);
            return $begin <= $today && $end >= $today;
        };

        foreach ($this->categories as $category) {
            foreach ($category->discounts as $discount) {
                if ($checkDiscount($discount)) {
                    $maxDiscount = max($maxDiscount, $discount->value);
                }
            }

            if ($category->parent !== null) {
                foreach ($category->parent->discounts as $discount) {
                    if ($checkDiscount($discount)) {
                        $maxDiscount = max($maxDiscount, $discount->value);
                    }
                }
            }
        }

        return $maxDiscount;
    }

    public function getDiscountPrice(): float
    {
        return PriceHelper::getDiscountPrice($this->price, $this->getDiscount());
    }

    public function getLegal(): ActiveQuery
    {
        return $this->hasOne(Legal::class, ['id' => 'legal_id']);
    }

    public function getCategories(): ActiveQuery
    {
        return $this->hasMany(Category::class, ['id' => 'category_id'])
            ->viaTable('{{%category_products}}', ['product_id' => 'id']);
    }
}
