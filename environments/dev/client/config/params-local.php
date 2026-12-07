<?php
return [
    'jwt' => [
        'issuer' => 'https://localhost:8080',  //name of your project (for information only)
        'audience' => 'https://localhost:8081',  //description of the audience, eg. the website using the authentication (for info only)
        'id' => '',  //a unique identifier for the JWT, typically a random string
        'expire' => '+1 day', //modify DateTimeImmutable.
    ]
];
