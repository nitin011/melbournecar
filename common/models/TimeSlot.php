<?php

namespace common\models;

use yii\base\Model;

class TimeSlot extends Model
{
    public $id;
    public $label;
    public $start_time;

    public static function defaults(): array
    {
        return [
            new self(['id' => 1, 'label' => '09:00 AM - 10:00 AM', 'start_time' => '09:00']),
            new self(['id' => 2, 'label' => '11:00 AM - 12:00 PM', 'start_time' => '11:00']),
            new self(['id' => 3, 'label' => '02:00 PM - 03:00 PM', 'start_time' => '14:00']),
            new self(['id' => 4, 'label' => '04:00 PM - 05:00 PM', 'start_time' => '16:00']),
        ];
    }
}
