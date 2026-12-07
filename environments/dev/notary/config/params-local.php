<?php
return [
    'jwt' => [
        'issuer' => 'https://localhost:8084',  //name of your project (for information only)
        'audience' => 'https://localhost:8085',  //description of the audience, eg. the website using the authentication (for info only)
        'id' => 'g8Gz3ww9vc9g5P7cV9UHOjFiKhHR9tBsqbIaSLstxTTWR3yEpmEN=',  //a unique identifier for the JWT, typically a random string
        'expire' => '+1 day', //modify DateTimeImmutable.
    ]
];
