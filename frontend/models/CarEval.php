<?php

namespace app\models;

use yii\base\Model;

class CarEval extends Model {

    public $Transmission;
    public $Model;
    public $Make;
    public $BuildYr;

    public function rules() {
        return [
            [['Transmission', 'Model', 'Make', 'BuildYr'], 'safe'],
        ];
    }

    public static function name($id) {
        $detail = [
            6 => 'Full Mixed History',
            5 => 'Full Genuine History',
            4 => 'Full Non-Genuine History',
            3 => 'Partial History',
            2 => 'Missing Book / No History',
            1 => 'Yes (Legacy, not recommended)',
            0 => 'No (Legacy, not recommended)',
        ];

        return $detail[$id] ?? false;
    }
}
