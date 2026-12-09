<?php

namespace Shop\ReadServices;

use Core\Entities\Category\Category;
use Core\Entities\Product\Product;
use Core\Form\BaseSearchForm;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;
use yii\data\BaseDataProvider;
use yii\data\Pagination;

class ProductSearcher
{
    public function search(BaseSearchForm $form): BaseDataProvider
    {
        if (! $form->validate()) {
            return new ActiveDataProvider([
                'query' => Product::find()->andWhere('1 = 0'),
                'pagination' => ['pageSize' => $form->limit],
            ]);
        }


        $query = Product::find()->with('categories');

        $countQuery = clone $query;
        $totalCount = $countQuery->count();

        $pagination = new Pagination([
            'totalCount' => $totalCount,
            'pageSize' => $form->limit,
            'page' => $form->page - 1,
        ]);

        $products = $query
            ->offset($pagination->offset)
            ->limit($pagination->limit)
            ->all();

        return new ArrayDataProvider([
            'allModels' => $this->buildArray($products),
            'pagination' => [
                'pageSize' => $form->limit,
                'totalCount' => $totalCount,
            ],
            'sort' => [
                'attributes' => ['name'],
            ],
        ]);
    }

    private function buildArray(array $products): array
    {
        return array_map(function (Product $product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'categories' => array_map(fn(Category $category) => [
                    'id' => $category->id,
                    'parentId' => $category->parent_id,
                    'name' => $category->name
                ], $product->categories),
            ];
        }, $products);
    }
}
