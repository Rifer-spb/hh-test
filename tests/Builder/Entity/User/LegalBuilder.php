<?php

namespace Tests\Builder\Entity\User;

use App\Entity\Role\Role;
use App\Entity\User\Legal\Legal;
use App\Entity\User\Legal\WhatsAppField;
use App\Entity\User\PasswordHash;
use App\Entity\User\User;
use App\Type\EmailType;

class LegalBuilder
{
    private $id;
    private $role;
    private $email;
    private $passwordHash;
    private $time;
    private $status;
    private $whatsApp;

    public function __construct()
    {
        $this->id = 1;
        $this->email = 'legal@test.ru';
        $this->passwordHash = 'password_hash';
        $this->time = time();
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

    public function withStatus(int $status): self
    {
        $model = clone $this;
        $model->status = $status;
        return $model;
    }

    public function withWhatsApp(string $apiUrl, string $apiKey, string $apiId, string $phone): self
    {
        $model = clone $this;
        $model->whatsApp = new WhatsAppField($apiUrl, $apiKey, $apiId, $phone);
        return $model;
    }

    public function build(): Legal
    {
        $model = Legal::newManager(
            new EmailType($this->email),
            new PasswordHash($this->passwordHash),
            $this->time,
            $this->role,
            $this->status
        );
        $model->id = $this->id;
        if ($this->whatsApp) {
            $model->editWhatsApp($this->whatsApp);
        }
        return $model;
    }
}