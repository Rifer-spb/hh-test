<?php

namespace Core\Entities\User;

use Core\Entities\AbstractEntity;

/**
 * @property int $user_refresh_tokenID
 * @property int $urf_userID
 * @property string $urf_token
 * @property string $urf_ip
 * @property string $urf_user_agent
 * @property string $urf_created
 */
class UserRefreshToken extends AbstractEntity
{
    public static function tableName(): string
    {
        return '{{%user_refresh_tokens}}';
    }

    public static function create(User $user, string $token, string $ip, string $userAgent): self
    {
        $model = new self();
        $model->urf_userID = $user->id;
        $model->urf_token = $token;
        $model->urf_ip = $ip;
        $model->urf_user_agent = $userAgent;
        $model->urf_created = gmdate('Y-m-d H:i:s');
        $model->saveOrFail();
        return $model;
    }

    public static function getByRefreshToken(string $token): ?self
    {
        return UserRefreshToken::findOne(['urf_token' => $token]);
    }
}
