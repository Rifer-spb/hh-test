<?php
namespace common\filters\auth;

use Yii;

class JwtValidationData extends \common\components\Jwt\JwtValidationData {

    public function init() {
        $jwtParams = Yii::$app->params['jwt'];
        $this->validationData->setIssuer($jwtParams['issuer']);
        $this->validationData->setAudience($jwtParams['audience']);
        $this->validationData->setId($jwtParams['id']);
        parent::init();
    }

}