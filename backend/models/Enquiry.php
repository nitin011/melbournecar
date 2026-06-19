<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "enquiry".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $mobile
 * @property string|null $email
 * @property int|null $car_id
 * @property string|null $message
 * @property int $status
 */
class Enquiry extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'enquiry';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'mobile', 'email', 'car_id', 'message'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [['car_id', 'status'], 'integer'],
            [['message'], 'string'],
            [['name', 'mobile', 'email'], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'mobile' => Yii::t('app', 'Mobile'),
            'email' => Yii::t('app', 'Email'),
            'car_id' => Yii::t('app', 'Car ID'),
            'message' => Yii::t('app', 'Message'),
            'status' => Yii::t('app', 'Status'),
        ];
    }

}