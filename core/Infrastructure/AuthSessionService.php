<?php

namespace Core\Infrastructure;

use Core\Entities\User\User;
use Core\Entities\User\UserRefreshToken;

class AuthSessionService
{
    private const REFRESH_TOKEN_NAME = 'refresh_token';

    public function __construct(
        private Jwt $jwt
    )
    {
    }

    public function create(User $user): string
    {
        $token = UserRefreshToken::create(
            $user,
            \Yii::$app->security->generateRandomString(200),
            \Yii::$app->request->userIP,
            \Yii::$app->request->userAgent
        );

        \Yii::$app->response->cookies->add(
            new \yii\web\Cookie([
                'name' => self::REFRESH_TOKEN_NAME,
                'value' => $token->urf_token,
                'httpOnly' => true,
                'sameSite' => null,
                'secure' => true,
                'path' => '/auth',
                'expire' => time() + ((60*60*24)*14),
            ])
        );

        return (string)$this->jwt->generate($user);
    }

    public function findRefreshToken(): ?string
    {
        return \Yii::$app->request->cookies->getValue(self::REFRESH_TOKEN_NAME);
    }

    public function delete(): void
    {
        if (!$token = $this->findRefreshToken()) {
            return;
        }

        $token = UserRefreshToken::getByRefreshToken($token);
        $token?->delete();

        \Yii::$app->response->cookies->remove(self::REFRESH_TOKEN_NAME);
    }
}
