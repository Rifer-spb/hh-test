<?php

namespace Core\Entities\User;

use Core\Model\AbstractEntity;
use Core\Model\NotFoundException;
use Core\Model\User\PasswordHash;
use Core\Model\User\PasswordResetToken;
use Core\Model\User\Role;
use Core\Model\User\RoleAssignment;
use Core\Model\User\UserName;
use Core\Model\User\VerifyToken;
use Core\Type\EmailType;
use Core\Type\PhoneType;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property int $type
 * @property string $username
 * @property string $fullname
 * @property string $first_name
 * @property string $second_name
 * @property string $last_name
 * @property string $email
 * @property string $password_hash
 * @property string $password_reset_token
 * @property string $verify_email_token
 * @property int $created_at
 * @property int $status
 * @property int|null $phone
 * @property int $t_chat_id
 * @property int $holiday_from
 * @property int $holiday_to
 * @property int $loggedIn
 * @property int $admin
 * @property int $cookie_policy_confirm_date
 * @property int $personal_data_confirm_date
 *
 * @property RoleAssignment[] $assignmentRoles
 */
class User extends AbstractEntity implements IdentityInterface {

    public const STATUS_VERIFY = 5;
    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return '{{%user}}';
    }

    protected static function createByPhone(PhoneType $phone): static
    {
        $model = new static();
        $model->username = $phone->getValue();
        $model->phone = $phone->getValue();
        $model->status = self::STATUS_ACTIVE;
        $model->created_at = time();
        $model->saveOrFail();
        return $model;
    }

    protected static function createByVerify(EmailType $email, VerifyToken $verifyToken): static
    {
        $model = new static();
        $model->username = $email->getValue();
        $model->email = $email->getValue();
        $model->verify_email_token = $verifyToken->getValue();
        $model->status = self::STATUS_VERIFY;
        $model->created_at = time();
        $model->saveOrFail();
        return $model;
    }

    protected static function signUpManager(
        EmailType $email,
        PasswordHash $password,
        VerifyToken $verifyToken
    ) : static {
        $model = new static();
        $model->username = $email->getValue();
        $model->email = $email->getValue();
        $model->setPasswordHash($password);
        $model->verify_email_token = $verifyToken->getValue();
        $model->status = self::STATUS_ACTIVE;
        $model->created_at = time();
        $model->saveOrFail();
        return $model;
    }

    protected function assignRole(Role $role): void
    {
        RoleAssignment::create($this, $role);
    }

    public function getLogName(): string
    {
        return $this->username;
    }

    public function getShortName(): ?string
    {
        $name = $this->first_name;
        if(!empty($this->second_name)) {
            $name .= ' '.mb_substr($this->second_name, 0, 1, 'UTF-8').'.';
        }
        if(!empty($this->last_name)) {
            $name .= mb_substr($this->last_name, 0, 1, 'UTF-8').'.';
        }
        return $name;
    }

    public static function findManagerByUserName(string $username) : ?User
    {
        return static::find()
            ->alias('u')
            ->joinWith('assignmentRoles r', false)
            ->where(['IN','r.item_name',[Role::ROLE_PHYS, Role::ROLE_LEGAL]])
            ->andWhere(['u.username' => $username])
            ->one();
    }

    public static function hasManagerByVerifyToken(string $token) : bool
    {
        return static::find()
            ->alias('u')
            ->joinWith('assignmentRoles r', false)
            ->where(['IN','r.item_name',[Role::ROLE_PHYS, Role::ROLE_LEGAL]])
            ->andWhere(['u.verify_email_token' => $token])
            ->exists();
    }

    public static function hasManagerByEmail(string $email) : bool
    {
        return static::find()
            ->alias('u')
            ->joinWith('assignmentRoles r', false)
            ->where(['IN','r.item_name',[Role::ROLE_PHYS, Role::ROLE_LEGAL]])
            ->andWhere(['u.email' => $email])
            ->exists();
    }

    public static function hasManagerByPasswordResetToken(string $token) : bool
    {
        return static::find()
            ->alias('u')
            ->joinWith('assignmentRoles r', false)
            ->where(['IN','r.item_name', [Role::ROLE_PHYS, Role::ROLE_LEGAL]])
            ->andWhere(['u.password_reset_token' => $token])
            ->exists();
    }

    public static function findManagerByPasswordResetToken(string $token) : ?User
    {
        return User::find()
            ->alias('u')
            ->joinWith('assignmentRoles r', false)
            ->where(['IN','r.item_name', [Role::ROLE_PHYS, Role::ROLE_LEGAL]])
            ->andWhere(['u.password_reset_token' => $token])
            ->one();
    }

    public static function getManagerByPasswordResetToken(string $token) : User
    {
        $model = self::findManagerByPasswordResetToken($token);
        if(!$model) {
            throw new \DomainException('Пользователь не найден.');
        }
        return $model;
    }

    public static function getByVerifyToken(string $token) : static
    {
        if(!$model = static::findOne(['verify_email_token' => $token])) {
            throw new \DomainException('User not found.');
        }
        return $model;
    }

    public function verified(VerifyToken $token) : void
    {
        if(!$this->isStatusVerify()) {
            throw new \DomainException('User does not have verify status.');
        }
        if($this->verify_email_token !== $token->getValue()) {
            throw new \DomainException('Verify token is not valid.');
        }
        $this->verify_email_token = null;
        $this->status = self::STATUS_ACTIVE;
    }

    public function isStatusVerify() : bool
    {
        return $this->status === self::STATUS_VERIFY;
    }

    public function isStatusActive() : bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public static function getManagerByUserName(string $username) : User
    {
        if (!$model = static::findManagerByUserName($username)) {
            throw new \DomainException('Пользователь не найден.');
        }
        return $model;
    }

    public function getTypeName(): string
    {
        return 'Пользователь';
    }

    public function getName(): string
    {
        if (empty($this->fullname)) {
            return $this->getTypeName();
        }
        return $this->getShortName();
    }

    public function hasCookiePolicyConfirmDate(): bool
    {
        return $this->cookie_policy_confirm_date > 0;
    }

    public function setCookiePolicyConfirmDate(int $date): void
    {
        $this->cookie_policy_confirm_date = $date;
    }

    public function hasPersonalDataConfirmDate(): bool
    {
        return !empty($this->personal_data_confirm_date);
    }

    public function setPersonalDataConfirmDate(int $date): void
    {
        $this->personal_data_confirm_date = $date;
    }

    public function getPersonalDataConfirmDate(): int
    {
        return $this->personal_data_confirm_date;
    }

    public function editName(UserName $name): void
    {
        $this->first_name = $name->firstName;
        $this->second_name = $name->secondName;
        $this->last_name = $name->lastName;
        $this->updateFullName();
    }

    private function updateFullName(): void
    {
        $this->fullname = "$this->first_name $this->second_name $this->last_name";
    }

    public function isActive(): bool
    {
        return $this->status == self::STATUS_ACTIVE;
    }

    public function isVerify(): bool
    {
        return $this->status == self::STATUS_VERIFY;
    }

    public function setPasswordHash(PasswordHash $hash): void
    {
        $this->password_hash = $hash->getValue();
    }

    public function activate(): void
    {
        if($this->isActive()) {
            throw new \DomainException('Пользователь уже активен.');
        }
        $this->verify_email_token = null;
        $this->status = self::STATUS_ACTIVE;
    }

    public function hasPasswordResetToken(): bool
    {
        return !empty($this->password_reset_token);
    }

    public function setPasswordResetToken(PasswordResetToken $token): void
    {
        $this->password_reset_token = $token->getValue();
    }

    public function updatePasswordHash(PasswordHash $password): void
    {
        if(!$this->hasPasswordResetToken()) {
            throw new \DomainException('Reset token is empty.');
        }
        $this->setPasswordHash($password);
        $this->password_reset_token = null;
    }

    public static function hasByEmail(string $email, ?int $exceptUserId = null): bool
    {
        $query = static::find()
            ->where([
                'OR',
                ['username' => $email],
                ['email' => $email]
            ]);
        if ($exceptUserId) {
            $query->andWhere(['!=', 'id', $exceptUserId]);
        }
        return $query->exists();
    }

    public static function findByEmail(string $email) : ?static
    {
        return static::find()->where(['email' => $email])->one();
    }

    public static function hasByVerifyEmailToken(string $token): bool
    {
        return static::find()->where(['verify_email_token' => $token])->exists();
    }

    public static function getByVerifyEmailToken(string $token): static
    {
        if (!$model = static::findOne(['verify_email_token' => $token])) {
            throw new NotFoundException('Пользователь не найден.');
        }

        return $model;
    }

    public static function findActiveByUsername(string $username): ?static
    {
        return static::findOne([
            'username' => $username,
            'status' => User::STATUS_ACTIVE
        ]);
    }

    public static function getActiveByUsername(string $username): static
    {
        if (!$model = static::findActiveByUsername($username)) {
            throw new NotFoundException('Пользователь не найден.');
        }
        return $model;
    }

    public static function hasByUsername(string $username): bool
    {
        return static::find()->where(['username' => $username])->exists();
    }

    public static function getByEmail(string $email): static
    {
        if (!$model = static::findOne(['email' => $email])) {
            throw new NotFoundException('Пользователь не найден.');
        }
        return $model;
    }

    public static function hasByPasswordResetToken(string $token): bool
    {
        return static::find()->where(['password_reset_token' => $token])->exists();
    }

    public static function getByPasswordResetToken(string $token): static
    {
        if (!$model = static::findOne(['password_reset_token' => $token])) {
            throw new NotFoundException('Пользователь не найден.');
        }
        return $model;
    }

    public function getRoles(): array
    {
        return $this->getAssignmentRoles()->select('item_name')->column();
    }

    public function isClient() : bool
    {
        return in_array(Role::ROLE_CLIENT, $this->getRoles());
    }

    public function isNotary() : bool
    {
        return in_array(Role::ROLE_NOTARY, $this->getRoles());
    }

    public function getRole(): string
    {
        $roles = $this->assignmentRoles;
        if(!count($roles)) {
            throw new \DomainException('User has not a role.');
        }
        if(count($roles)>1) {
            throw new \DomainException('User has many roles.');
        }
        return $roles[0]->item_name;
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

    public function getAssignmentRoles(): ActiveQuery
    {
        return $this->hasMany(RoleAssignment::class, ['user_id' => 'id']);
    }
}
