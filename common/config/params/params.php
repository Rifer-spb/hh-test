<?php

$params = [
    'mail' => [
        'from' => ['support@0-cenka.ru']
    ]
];

/*
if (file_exists(__DIR__ . '/params-local.php')) {
    $params['defaultUsers'] = require __DIR__ . '/default-users-local.php';
}
*/

return $params;
