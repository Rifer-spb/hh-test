<?php
return [
    'jwt' => [
        'issuer' => 'https://not-api.0-cenka.ru',  //name of your project (for information only)
        'audience' => 'https://нотариусы.наследство.онлайн',  //description of the audience, eg. the website using the authentication (for info only)
        'id' => '',  //a unique identifier for the JWT, typically a random string
        'expire' => '+1 day', //modify DateTimeImmutable.
    ]
];
