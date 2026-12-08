<?php

namespace Core\Entities\User;

use Core\Entities\AbstractMandatoryQuery;

class UserQuery extends AbstractMandatoryQuery
{
    protected function withRole(string $role, string $alias): void
    {
        $alias = $alias ? $alias . '.' : '';

        $this->innerJoin(
            '{{%auth_assignment}} auth_assignment',
            "auth_assignment.user_id = CAST({$alias}id AS VARCHAR)"
        );
        $this->andWhere(['auth_assignment.item_name' => $role]);
    }

    protected function mandatoryConditions(string $alias): void
    {
        // TODO: Implement mandatoryConditions() method.
    }
}
