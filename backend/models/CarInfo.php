<?php

namespace backend\models;

use Yii;
use yii\helpers\Inflector;
use Hashids\Hashids;

/**
 * This is the model class for table "carInfo".
 *
 * @property int $id
 * @property string|null $Body
 * @property string|null $BuildMth
 * @property string|null $BuildYr
 * @property string|null $Ccy
 * @property string|null $CompMth
 * @property string|null $CompYr
 * @property int|null $Conditions
 * @property int|null $Cylinders
 * @property string|null $Description
 * @property int|null $Doors
 * @property string|null $Drive
 * @property string|null $EngineNo
 * @property string|null $EntryDate
 * @property string|null $Ext_Colour
 * @property string|null $FinalPrice
 * @property string|null $Fuel
 * @property int|null $CID
 * @property string|null $Int_Colour
 * @property string|null $Images
 * @property string|null $KM
 * @property string|null $Litres
 * @property string|null $Make
 * @property string|null $Model
 * @property string|null $MY
 * @property string|null $Notes
 * @property int|null $Reconditioning
 * @property string|null $ReconditioningTxt
 * @property string|null $RegExpiry
 * @property string|null $Registration
 * @property string|null $Seats
 * @property string|null $Series
 * @property string|null $ServiceHistory
 * @property string|null $SpareKey
 * @property string|null $Traded
 * @property string|null $Transmission
 * @property string|null $URL
 * @property string|null $Variant
 * @property string|null $VIN
 * @property int $sold_status
 * @property int $car_status
 * @property string|null $status
 */
class CarInfo extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'carInfo';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['Description', 'Notes', 'ReconditioningTxt', 'URL', 'Images'], 'string'],
            [['Conditions', 'Cylinders', 'Doors', 'CID', 'Reconditioning', 'sold_status', 'car_status'], 'integer'],
            [['EntryDate', 'RegExpiry'], 'safe'],
            [[
            'Body', 'BuildMth', 'BuildYr', 'Ccy', 'CompMth', 'CompYr', 'Drive', 'EngineNo',
            'Ext_Colour', 'FinalPrice', 'Fuel', 'Int_Colour', 'KM', 'Litres', 'Make', 'Model',
            'MY', 'Registration', 'Seats', 'Series', 'ServiceHistory', 'SpareKey', 'Traded',
            'Transmission', 'Variant', 'VIN', 'status'
                ], 'string', 'max' => 200],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'Body' => 'Body',
            'BuildMth' => 'Build Month',
            'BuildYr' => 'Build Year',
            'Ccy' => 'Currency',
            'CompMth' => 'Completion Month',
            'CompYr' => 'Completion Year',
            'Conditions' => 'Condition',
            'Cylinders' => 'Cylinders',
            'Description' => 'Description',
            'Doors' => 'Doors',
            'Drive' => 'Drive',
            'EngineNo' => 'Engine Number',
            'EntryDate' => 'Entry Date',
            'Ext_Colour' => 'Exterior Colour',
            'FinalPrice' => 'Final Price',
            'Fuel' => 'Fuel',
            'CID' => 'CID',
            'Int_Colour' => 'Interior Colour',
            'KM' => 'Kilometers',
            'Litres' => 'Litres',
            'Make' => 'Make',
            'Model' => 'Model',
            'MY' => 'Model Year',
            'Notes' => 'Notes',
            'Reconditioning' => 'Reconditioning',
            'ReconditioningTxt' => 'Reconditioning Notes',
            'RegExpiry' => 'Registration Expiry',
            'Registration' => 'Registration',
            'Seats' => 'Seats',
            'Series' => 'Series',
            'ServiceHistory' => 'Service History',
            'SpareKey' => 'Spare Key',
            'Traded' => 'Traded',
            'Transmission' => 'Transmission',
            'URL' => 'URL',
            'Variant' => 'Variant',
            'VIN' => 'VIN',
            'sold_status' => 'Sold Status',
            'car_status' => 'Car Status',
            'status' => 'Status',
        ];
    }

    public function getSlug() {
        return Inflector::slug($this->Make . ' ' . $this->Model);
    }

    public function getHashId() {
        static $hashids;

        if ($hashids === null) {
            $hashids = new Hashids(
                    Yii::$app->params['hashidsSalt'],
                    Yii::$app->params['hashidsMinLength']
            );
        }

        return $hashids->encode($this->id);
    }

    public static function findByHashId($hashId) {
        $hashids = new Hashids(
                Yii::$app->params['hashidsSalt'],
                Yii::$app->params['hashidsMinLength']
        );

        $decoded = $hashids->decode($hashId);

        if (empty($decoded)) {
            return null;
        }

        return static::findOne($decoded[0]);
    }
}
