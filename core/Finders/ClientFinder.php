<?php

namespace Core\Finders;

use Core\Entities\User\Client;

class ClientFinder
{
    public static function findByPhone(int $phone): ?Client
    {
        return Client::findOne(['username' => $phone]);
    }
}
