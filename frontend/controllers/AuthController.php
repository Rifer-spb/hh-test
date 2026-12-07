<?php

namespace client\controllers;

use Client\Form\Auth\VerifyPhoneCodeWithPolicyForm;
use Client\ReadModel\User\ClientProfileGetter;
use Client\UseCase\Auth\VerifySmsCodeUseCase;
use Client\UseCase\Auth\VerifySmsCodeWithPolicyUseCase;
use Core\Auth\AuthSession;
use Core\Form\Auth\CreateAuthPhoneCodeForm;
use Core\Form\Auth\VerifyPhoneCodeForm;
use Core\Model\User\AdminAuthToken;
use Core\Model\User\Role;
use Core\Model\User\User;
use Core\Model\User\UserRefreshToken;
use Core\UseCase\Auth\SendSmsCodeUseCase;
use Yii;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\UnauthorizedHttpException;

class AuthController extends Controller {

    public function __construct(
        $id,
        $module,
        private AuthSession $authSession,
        private SendSmsCodeUseCase $sendSmsCodeUseCase,
        private VerifySmsCodeUseCase $verifySmsCodeUseCase,
        private VerifySmsCodeWithPolicyUseCase $verifySmsCodeWithPolicyUseCase,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionSendCode()
    {
        $form = new CreateAuthPhoneCodeForm();

        if (!$form->load(Yii::$app->request->post(),'')) {
            throw new BadRequestHttpException();
        }

        if(!$form->validate()) {
            return [
                'form' => $form,
                'time' => $form->time
            ];
        }

        try {
            $phoneCode = $this->sendSmsCodeUseCase->execute($form->phone);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }

        return ['time' => $phoneCode->date];
    }

    public function actionVerifyCode()
    {
        $form = new VerifyPhoneCodeForm();

        if(!$form->load(Yii::$app->request->post(),'')) {
            throw new BadRequestHttpException();
        }

        if(!$form->validate()) {
            return $form;
        }

        try {
            [$needPolicyConfirm, $client] = $this->verifySmsCodeUseCase->execute($form);

            if ($needPolicyConfirm) {
                return ['isConsentPolicyOutdated' => true];
            }

            return $this->getSession($client);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionConsentPolicyConfirm()
    {
        $form = new VerifyPhoneCodeWithPolicyForm();

        if(!$form->load(Yii::$app->request->post(),'')) {
            throw new BadRequestHttpException();
        }

        if(!$form->validate()) {
            return $form;
        }

        try {
            $client = $this->verifySmsCodeWithPolicyUseCase->execute($form);
            return $this->getSession($client);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionLogout()
    {
        try {
            $this->authSession->delete();
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
        return true;
    }

    public function actionRefreshToken()
    {
        $token = $this->authSession->findRefreshToken();

        if (!$token) {
            throw new UnauthorizedHttpException('The refresh token no longer exists.');
        }

        $refreshToken = UserRefreshToken::getByRefreshToken($token);

        try {
            return $this->getSession($refreshToken->user);
        } catch (\DomainException $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionLoginByManagerToken($token): array
    {
        $adminToken = AdminAuthToken::findByToken($token);

        if (!$adminToken) {
            throw new NotFoundHttpException('Token not found.');
        }

        try {
            return $this->getSession($adminToken->user);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    private function getSession(User $user) : array
    {
        return [
            'user' => ClientProfileGetter::get($user->id),
            'role' => Role::ROLE_CLIENT,
            'token' => $this->authSession->create($user),
            'isConsentPolicyOutdated' => false
        ];
    }
}
