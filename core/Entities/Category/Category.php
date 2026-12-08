<?php

namespace Core\Entities\Category;

use Core\Entities\AbstractEntity;
use yii\db\ActiveQuery;

/**
 * @property int $id
 * @property int $parent_id
 * @property string $name
 * @property bool $display
 *
 * @property Category $parent
 * @property CategoryDiscount[] $discounts
 */
class Category extends AbstractEntity
{
    public static function tableName(): string
    {
        return '{{%categories}}';
    }

    public function getParent(): ActiveQuery
    {
        return $this->hasOne(Category::class, ['id' => 'parent_id']);
    }

    public function getDiscounts(): ActiveQuery
    {
        return $this->hasMany(CategoryDiscount::class, ['category_id' => 'id']);
    }
}
