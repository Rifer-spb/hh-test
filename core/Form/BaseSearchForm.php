<?php

namespace Core\Form;

use yii\base\Model;

class BaseSearchForm extends Model
{
    public $page = 1;
    public $limit = 20;

    public function rules(): array
    {
        return [
            [['page'],'integer', 'min' => 1]
        ];
    }
}
