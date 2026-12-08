<?php

namespace Core\Entities\User;

use Core\Entities\AbstractEntity;
use Core\Entities\EntityNotFoundException;
use Core\Types\NationalPhone;
use Core\Types\Role;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $username
 * @property string $password_hash
 * @property int $discount
 * @property int $status
 *
 * @property UserRefreshToken[] $refreshTokens
 */
class User extends AbstractEntity implements IdentityInterface {

    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%users}}';
    }

    protected static function new(NationalPhone $phone): static
    {
        $model = new static();
        $model->username = $phone->getValue();
        $model->status = self::STATUS_ACTIVE;
        $model->saveOrFail();

        return $model;
    }

    protected function assignRole(Role $role): void
    {
        $auth = \Yii::$app->authManager;
        $authRole = $auth->getRole($role->value);

        if ($authRole === null) {
            throw new EntityNotFoundException("Роль '{$role->value}' не найдена.");
        }

        $auth->assign($authRole, $this->id);
    }

    /******************************************************************************/

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id) : ?self
    {
        return static::findOne([
            'id' => $id,
            'status' => self::STATUS_ACTIVE
        ]);
    }

    /**
     * @param mixed $token
     * @param null $type
     * @return array|ActiveRecord|IdentityInterface|null
     */
    public static function findIdentityByAccessToken($token, $type = null): array|ActiveRecord|IdentityInterface|null
    {
        return static::find()
            ->where(['id' => $token->claims()->get('uid') ])
            ->one();
    }

    /**
     * @return int|mixed|string
     */
    public function getId(): mixed
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey(): string {}

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    public function getRefreshTokens(): ActiveQuery
    {
        return $this->hasMany(UserRefreshToken::class, ['urf_userID' => 'id']);
    }
}
