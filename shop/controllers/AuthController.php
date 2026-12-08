<?php

namespace shop\controllers;

use Core\Entities\User\User;
use Core\Finders\UserFinder;
use Core\Infrastructure\AuthSessionService;
use Core\Services\UserService;
use Core\Types\NationalPhone;
use Shop\Form\LoginForm;
use Yii;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;
use yii\web\UnauthorizedHttpException;

class AuthController extends Controller
{
    public function __construct(
        $id,
        $module,
        private UserService $userService,
        private AuthSessionService $sessionService,
        $config = []
    ) {
        parent::__construct($id, $module, $config);
    }

    public function actionLogin()
    {
        $form = new LoginForm();

        if(! $form->load(Yii::$app->request->post(),'')) {
            throw new BadRequestHttpException();
        }

        if(! $form->validate()) {
            return $form;
        }

        try {
            $user = $this->userService->createClient(
                new NationalPhone($form->phone)
            );

            return $this->getSession($user);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    public function actionLogout()
    {
        try {
            $this->sessionService->delete();
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
        return true;
    }

    public function actionRefreshToken()
    {
        $token = $this->sessionService->findRefreshToken();

        if (! $token) {
            throw new UnauthorizedHttpException('Refresh token not found.');
        }

        $user = UserFinder::getByRefreshToken($token);

        try {
            return $this->getSession($user);
        } catch (\Exception $e) {
            Yii::$app->errorHandler->logException($e);
            throw $e;
        }
    }

    private function getSession(User $user): array
    {
        return ['token' => $this->sessionService->create($user)];
    }
}
