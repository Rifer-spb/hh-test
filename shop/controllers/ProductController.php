<?php

namespace shop\controllers;

use Yii;
use Core\Form\BaseSearchForm;
use Shop\ReadServices\ProductSearcher;

class ProductController extends MainController
{
    public function __construct(
        $id,
        $module,
        private ProductSearcher $searcher,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionSearch()
    {
        $form = new BaseSearchForm();
        $form->load(Yii::$app->request->queryParams, '');

        return $this->searcher->search($form);
    }
}
