<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "CarImages".
 *
 * @property int $id
 * @property int $car_id
 * @property string $images
 */
class CarImages extends \yii\db\ActiveRecord {

    public static function tableName() {
        return 'carImages';
    }

    public function rules() {
        return [
            [['images'], 'string', 'max' => 200],
            [['car_id'], 'integer'],
        ];
    }

    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'car_id' => Yii::t('app', 'Car ID'),
            'images' => Yii::t('app', 'Images'),
        ];
    }
}
