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
class CarFiles extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'carFiles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 1],
            [['name', 'upload_time'], 'required'],
            [['upload_time', 'status'], 'integer'],
            [['name'], 'string', 'max' => 255],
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
            'upload_time' => Yii::t('app', 'Upload Time'),
            'status' => Yii::t('app', 'Status'),
        ];
    }

}