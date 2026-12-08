<?php

namespace shop\controllers;

use Core\ReadServices\CategoryReadService;

class CategoryController extends MainController
{
    public function __construct(
        $id,
        $module,
        private CategoryReadService $service,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionGetAll()
    {
        return $this->service->getTree();
    }
}
