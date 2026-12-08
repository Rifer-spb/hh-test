<?php

namespace shop\controllers;

use yii\rest\Controller;
use yii\web\NotFoundHttpException;

class SiteController extends Controller
{
    public function actionError(): NotFoundHttpException
    {
        return new NotFoundHttpException('The requested page does not exist.');
    }
}
