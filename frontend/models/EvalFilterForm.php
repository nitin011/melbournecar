<?php

namespace app\models;

use yii\base\Model;

class EvalFilterForm extends Model
{
    public $Transmission;
    public $Make;
    public $Model;
    public $buildYears;

    public function rules()
    {
        return [
            [['Transmission', 'Make', 'Model','buildYears'], 'safe'],
        ];
    }
}