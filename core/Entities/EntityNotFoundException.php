<?php

namespace Core\Entities;

class EntityNotFoundException extends \DomainException
{
    public function __construct(string $message = 'Не найдено')
    {
        parent::__construct($message, 404);
    }
}
