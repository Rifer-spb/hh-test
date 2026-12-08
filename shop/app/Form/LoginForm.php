<?php

namespace Shop\Form;

use yii\base\Model;
use Core\Validators\PhoneValidator;

class LoginForm extends Model
{
    public $phone;

    public function rules() : array
    {
        return [
            [['phone'],'required','message' => 'Поле обязательно к заполнению.'],
            [['phone'],'trim'],
            [['phone'],'integer','message' => 'Телефон должен быть числом.'],
            ['phone','phoneValidate'],
        ];
    }

    public function phoneValidate($attribute, $params): void
    {
        if ($this->hasErrors()) {
            return;
        }

        if(!PhoneValidator::isNational($this->phone)) {
            $this->addError($attribute, 'Телефон не корректен.');
        }
    }
}
