<?php

namespace Core\Services;

use Core\Entities\User\Client;
use Core\Finders\ClientFinder;
use Core\Infrastructure\Transaction;
use Core\Types\NationalPhone;

class UserService
{
    public function createClient(NationalPhone $phone): Client
    {
        $user = ClientFinder::findByPhone($phone->getValue());

        if (! $user) {
            $user = Transaction::run(function () use ($phone) {
                return Client::create($phone);
            });
        }

        return $user;
    }
}
