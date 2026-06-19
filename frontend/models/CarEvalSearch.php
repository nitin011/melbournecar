<?php

namespace frontend\models;

use yii\base\Model;

class CarEvalSearch extends Model {

    public $Make;
    public $Model;
    public $Transmission;
    public $BuildYr;

    public function rules() {
        return [
            [['Make', 'Model', 'Transmission', 'BuildYr'], 'safe'],
        ];
    }

    public function search($data, $params) {
        $this->load($params);

        return array_filter($data, function ($item) {
            if ($this->Make && stripos($item['Make'], $this->Make) === false)
                return false;
            if ($this->Model && stripos($item['Model'], $this->Model) === false)
                return false;
            if ($this->Transmission && stripos($item['Transmission'], $this->Transmission) === false)
                return false;
            if ($this->BuildYr && stripos($item['BuildYr'], $this->BuildYr) === false)
                return false;
            return true;
        });
    }
}
