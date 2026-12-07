<?php

namespace Tests\Builder\Entity\User;

use App\Entity\Client\Client\Client;
use App\Entity\Role\Role;
use App\Entity\User\Name;
use App\Entity\User\User;
use App\Type\PhoneType;

class ClientBuilder
{
    private $id;
    private $role;
    private $email;
    private $phone;
    private $time;
    private $firstName;
    private $secondName;
    private $lastName;
    private $status;

    public function __construct()
    {
        $this->id = 1;
        $this->email = 'client@test.ru';
        $this->phone = 79998887766;
        $this->time = time();
        $this->firstName = 'firstName';
        $this->secondName = 'secondName';
        $this->lastName = 'lastName';
        $this->status = User::STATUS_ACTIVE;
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

    public function withPhone(int $phone): self
    {
        $model = clone $this;
        $model->phone = $phone;
        return $model;
    }

    public function withTime(int $time): self
    {
        $model = clone $this;
        $model->time = $time;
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

    public function build(): Client
    {
        $model = Client::signUp(
            new PhoneType($this->phone),
            $this->role,
            $this->time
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
