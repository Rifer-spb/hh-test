<?php

namespace Core\Entities\Category;

use Core\Entities\AbstractEntity;

/**
 * @property int $id
 * @property int $category_id
 * @property string $begin_at
 * @property string $end_at
 * @property int $value
 */
class CategoryDiscount extends AbstractEntity
{
    public static function tableName(): string
    {
        return '{{%category_discounts}}';
    }
}
