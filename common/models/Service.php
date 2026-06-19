<?php

namespace common\models;

use yii\base\Model;

class Service extends Model
{
    public $id;
    public $name;
    public $description;
    public $duration_minutes = 60;

    public static function defaults(): array
    {
        return [
            new self([
                'id' => 1,
                'name' => 'Windshield Chip Repair',
                'description' => 'Resin repair for stone chips and small impact marks before damage spreads.',
                'duration_minutes' => 60,
            ]),
            new self([
                'id' => 2,
                'name' => 'Windshield Crack Repair',
                'description' => 'Repair support for short, repairable windshield cracks that need stabilisation.',
                'duration_minutes' => 60,
            ]),
        ];
    }
}
