<?php

namespace Tests\_fixtures\Contact;

use App\Entity\Contact\Contact;

class ContactFixture extends \yii\test\ActiveFixture {

    public $modelClass = Contact::class;
    public $dataFile = '@tests/_data/Contact/contacts.php';
    public $depends = [
        PhoneFixture::class,
        EmailFixture::class,
    ];
}