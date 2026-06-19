<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "carFiles".
 *
 * @property int $id
 * @property string $name
 * @property int $upload_time
 * @property int $status
 */
class CarData extends \yii\db\ActiveRecord {

    public static function tableName() {
        return 'carData';
    }

    public function rules()
{
    return [
        [['status'], 'default', 'value' => 1],
        [['publish_time', 'status'], 'integer'],

        // ✅ car_data required only if there's no file uploaded
        ['car_data', 'required', 'when' => function ($model) {
            return empty($_FILES['file']); // only required if no file uploaded
        }, 'whenClient' => false], // disable client-side check since this is API
    ];
}

    public function attributeLabels() {
        return [
            'id' => Yii::t('app', 'ID'),
            'car_data' => Yii::t('app', 'Car Data'),
            'publish_time' => Yii::t('app', 'Publish Time'),
            'status' => Yii::t('app', 'Status'),
        ];
    }
}
