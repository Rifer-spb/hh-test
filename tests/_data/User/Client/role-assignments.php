<?php

$roleName = \App\Entity\Role\Role::getClient();

return [
    [
        "item_name" => $roleName,
        "user_id" => 100,
        "created_at" => time(),
    ],
];