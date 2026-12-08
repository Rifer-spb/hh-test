<?php

namespace Core\ReadServices;

use Core\Finders\CategoryFinder;

class CategoryReadService
{
    public function getTree(): array
    {
        $categories = CategoryFinder::getAllVisible();

        $nodes = [];
        foreach ($categories as $category) {
            $nodes[$category->id] = [
                'id' => $category->id,
                'parentId' => $category->parent_id,
                'name' => $category->name,
                'children' => [],
            ];
        }

        $tree = [];
        foreach ($nodes as $id => &$node) {
            if ($node['parentId'] === null) {
                $tree[] = &$node;
            } elseif (isset($nodes[$node['parentId']])) {
                $nodes[$node['parentId']]['children'][] = &$node;
            }
        }

        return $tree;
    }
}
