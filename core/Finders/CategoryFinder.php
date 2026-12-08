<?php

namespace Core\Finders;

use Core\Entities\Category\Category;
use yii\db\Expression;

class CategoryFinder
{
    public static function getAllVisible(): array
    {
        return Category::find()
            ->where(['display' => true])
            ->orderBy(new Expression('parent_id NULLS FIRST, id ASC'))
            ->all();
    }
}
