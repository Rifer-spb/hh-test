<?php

namespace Core\Entities\User;

use Core\Types\Role;

class ClientQuery extends UserQuery
{
    protected function mandatoryConditions(string $alias): void
    {
        parent::mandatoryConditions($alias);

        parent::withRole(Role::USER->value, $alias);
    }
}
