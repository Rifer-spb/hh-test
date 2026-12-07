<?php

$roleName = \App\Entity\Role\Role::getPhys();

return [
    [
        "item_name" => $roleName,
        "user_id" => tests\PersonID::IVANOV_AI,
        "created_at" => time(),
    ],
];