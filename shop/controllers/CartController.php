<?php

namespace shop\controllers;

use Yii;
use Shop\Form\GetCartForm;
use Shop\ReadServices\CartGetter;
use yii\web\BadRequestHttpException;

class CartController extends MainController
{
    public function __construct(
        $id,
        $module,
        private CartGetter $cartGetter,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionIndex()
    {
        $form = new GetCartForm();

        if (!$form->load(Yii::$app->request->post(), '') || !$form->validate()) {
            throw new BadRequestHttpException();
        }

        return $this->cartGetter->get($this->getUser(), $form);
    }
}
