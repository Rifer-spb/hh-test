<?php

namespace shop\controllers;

use Core\ReadServices\DeliveryReadService;

class DeliveryController extends MainController
{
    public function __construct(
        $id,
        $module,
        private DeliveryReadService $service,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionGetAll()
    {
        return $this->service->getList();
    }
}
