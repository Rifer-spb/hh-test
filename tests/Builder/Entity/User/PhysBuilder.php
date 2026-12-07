<?php

namespace Tests\Builder\Entity\User;

use App\Entity\Role\Role;
use App\Entity\User\Name;
use App\Entity\User\PasswordHash;
use App\Entity\User\Phys\Phys;
use App\Entity\User\User;
use App\Type\EmailType;

class PhysBuilder
{
    private $id;
    private $role;
    private $email;
    private $passwordHash;
    private $time;
    private $verifyToken;
    private $firstName;
    private $secondName;
    private $lastName;
    private $status;

    public function __construct()
    {
        $this->id = 1;
        $this->email = 'phys@test.ru';
        $this->passwordHash = 'password_hash';
        $this->time = time();
        $this->verifyToken = 'verify_token';
        $this->firstName = 'firstName';
        $this->secondName = 'secondName';
        $this->lastName = 'lastName';
        $this->status = User::STATUS_VERIFY;
    }

    public function withId(int $id): self
    {
        $model = clone $this;
        $model->id = $id;
        return $model;
    }

    public function withRole(Role $role): self
    {
        $model = clone $this;
        $model->role = $role;
        return $model;
    }

    public function withEmail(string $email): self
    {
        $model = clone $this;
        $model->email = $email;
        return $model;
    }

    public function withPasswordHash(string $passwordHash): self
    {
        $model = clone $this;
        $model->passwordHash = $passwordHash;
        return $model;
    }

    public function withTime(int $time): self
    {
        $model = clone $this;
        $model->time = $time;
        return $model;
    }

    public function withVerifyToken(string $verifyToken): self
    {
        $model = clone $this;
        $model->verifyToken = $verifyToken;
        return $model;
    }

    public function withFirstName(string $firstName): self
    {
        $model = clone $this;
        $model->firstName = $firstName;
        return $model;
    }

    public function withSecondName(string $secondName): self
    {
        $model = clone $this;
        $model->secondName = $secondName;
        return $model;
    }

    public function withLastName(string $lastName): self
    {
        $model = clone $this;
        $model->lastName = $lastName;
        return $model;
    }

    public function withStatus(int $status): self
    {
        $model = clone $this;
        $model->status = $status;
        return $model;
    }

    public function build(): Phys
    {
        $model = Phys::newManager(
            new EmailType($this->email),
            new PasswordHash($this->passwordHash),
            $this->time,
            $this->role,
            $this->status
        );

        $model->id = $this->id;
        $model->editName(
            new Name(
                $this->firstName,
                $this->secondName,
                $this->lastName,
            )
        );

        return $model;
    }
}