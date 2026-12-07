<?php

namespace client\controllers;

use Core\Model\Object\ObjectEntity;
use yii\rest\Controller;

class ObjectsController extends Controller
{
    public function actionGetAll(): array
    {
        return array_map(function (ObjectEntity $object) {
            return [
                'id' => $object->id,
                'name' => $object->name,
                'name_alt' => $object->name_alt,
                'price' => $object->price_notar_el_otch,
                'priceSale' => $object->price_sale,
                'image' => $object->getImageLink(),
                'prompt' => $object->fileUploadPrompt?->text,
                'promptMobile' => $object->fileUploadPrompt?->text_mobile
            ];
        }, ObjectEntity::getAllNotary());
    }

    public function actionGetImage($id): void
    {
        $object = ObjectEntity::getById($id);
        $response = \Yii::$app->response;
        $response->format = \yii\web\Response::FORMAT_RAW;
        $response->headers->add('content-type','image/jpg');
        $response->data = file_get_contents($object->getImagePath());
    }
}
