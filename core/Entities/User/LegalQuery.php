<?php

namespace Core\Entities\User;

use Core\Types\Role;

class LegalQuery extends UserQuery
{
    protected function mandatoryConditions(string $alias): void
    {
        parent::mandatoryConditions($alias);

        parent::withRole(Role::LEGAL->value, $alias);
    }
}
