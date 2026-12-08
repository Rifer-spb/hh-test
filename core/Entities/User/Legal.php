<?php

namespace Core\Entities\User;

class Legal extends User
{
    public static function find(): LegalQuery
    {
        return new LegalQuery(static::class);
    }
}
