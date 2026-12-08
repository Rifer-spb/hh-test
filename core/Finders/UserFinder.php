<?php

namespace Core\Finders;

use Core\Entities\EntityNotFoundException;
use Core\Entities\User\User;

class UserFinder
{
    public static function getByRefreshToken(string $refreshToken): User
    {
        $user = User::find()
            ->joinWith('refreshTokens as rt')
            ->where(['rt.urf_token' => $refreshToken])
            ->one();

        if (! $user) {
            throw new EntityNotFoundException('Пользователь не найден.');
        }

        return $user;
    }
}
