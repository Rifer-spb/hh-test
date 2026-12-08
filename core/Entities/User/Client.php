<?php

namespace Core\Entities\User;

use Core\Types\NationalPhone;
use Core\Types\Role;

class Client extends User
{
    const REGISTER_DISCOUNT = 10;

    public static function find(): ClientQuery
    {
        return new ClientQuery(static::class);
    }

    public static function create(NationalPhone $phone): self
    {
        $user = parent::new($phone);
        $user->assignRole(Role::USER);
        $user->discount = self::REGISTER_DISCOUNT;
        $user->saveOrFail();
        return $user;
    }
}
