<?php

namespace backend\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CarInfo;

/**
 * CarInfoSearch represents the model behind the search form of `backend\models\CarInfo`.
 */
class CarInfoSearch extends CarInfo {

    /**
     * Multi-keyword search input (Tagify will populate CSV)
     * e.g. "audi, hardtop, black"
     *
     * @var string
     */
    public $globalSearch;

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            // integer fields
            [['id', 'Conditions', 'Cylinders', 'Doors', 'CID', 'Reconditioning', 'sold_status', 'car_status'], 'integer'],
            // safe (text) fields
            [[
            'Body', 'BuildMth', 'BuildYr', 'Ccy', 'CompMth', 'CompYr', 'Description', 'Drive',
            'EngineNo', 'EntryDate', 'Ext_Colour', 'FinalPrice', 'Fuel', 'Int_Colour', 'KM', 'Litres',
            'Make', 'Model', 'MY', 'Notes', 'ReconditioningTxt', 'RegExpiry', 'Registration', 'Seats',
            'Images', 'Series', 'ServiceHistory', 'SpareKey', 'Traded', 'Transmission', 'URL', 'Variant', 'VIN', 'status',
            'globalSearch'
                ], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios() {
        return Model::scenarios();
    }

    /**
     * Build query with multi-keyword (AND) search: each keyword must appear in at least one of the searchable columns.
     *
     * Uses `andWhere` + `or like` conditions to avoid direct SQL and parameter-binding issues.
     *
     * @param array $params GET params
     * @return ActiveDataProvider
     */
    public function search($params) {
        $query = CarInfo::find()
                ->where(['car_status' => 1])  // Always show active cars
                ->orderBy(['id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 15],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        /* -------------------------------------------------------------------
         * MULTI-KEYWORD SEARCH (LIKE VERSION — 100% WORKS)
         * Ex: audi, hardtop, black
         * ------------------------------------------------------------------- */
        if (!empty($this->globalSearch)) {

            $keywords = preg_split('/[\s,]+/', trim($this->globalSearch));

            $fields = [
                'CID', 'Make', 'Model', 'Body', 'Description', 'Registration',
                'Fuel', 'Transmission', 'Drive', 'Ext_Colour', 'Int_Colour',
                'Series', 'Variant', 'VIN', 'EngineNo', 'BuildYr'
            ];

            $or = ['or'];

            foreach ($keywords as $kw) {
                $or = ['or'];
                foreach ($fields as $col) {
                    $or[] = ['like', $col, $kw];
                }
                $query->andWhere($or);
            }
        }

        /* -------------------------------------------------------------------
         * DROPDOWN FILTERS
         * ------------------------------------------------------------------- */
        $query->andFilterWhere(['Make' => $this->Make])
                ->andFilterWhere(['Model' => $this->Model])
                ->andFilterWhere(['BuildYr' => $this->BuildYr]);
        
        $query->andFilterWhere(['CompMth' => $this->CompMth]);
        $query->andFilterWhere(['CompYr' => $this->CompYr]);
        $query->andFilterWhere(['BuildMth' => $this->BuildMth]);
        $query->andFilterWhere(['KM' => $this->KM]);
        $query->andFilterWhere(['Registration' => $this->Registration]);
        $query->andFilterWhere(['VIN' => $this->VIN]);
        $query->andFilterWhere(['sold_status' => $this->sold_status]);
        $query->andFilterWhere(['car_status' => $this->car_status]);
        $query->andFilterWhere(['sold_status' => $this->sold_status]);
        $query->andFilterWhere(['car_status' => $this->car_status]);

        return $dataProvider;
    }

    public function backsearch($params) {
        $query = CarInfo::find(); // Admin grid should show all cars, including inactive records.

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 15,
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC, // ✅ default sort
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        /* -------------------------------------------------------
         * MULTI-KEYWORD GLOBAL SEARCH (AND per keyword)
         * ------------------------------------------------------- */
        if (!empty($this->globalSearch)) {

            $keywords = preg_split('/[\s,]+/', trim($this->globalSearch));

            $fields = [
                'CID', 'Make', 'Model', 'Body', 'Description', 'Registration',
                'Fuel', 'Transmission', 'Drive', 'Ext_Colour', 'Int_Colour',
                'Series', 'Variant', 'VIN', 'EngineNo', 'BuildYr'
            ];

            foreach ($keywords as $kw) {
                $or = ['or'];
                foreach ($fields as $col) {
                    $or[] = ['like', $col, $kw];
                }
                $query->andWhere($or);
            }
        }

        /* -------------------------------------------------------
         * DROPDOWN FILTERS
         * ------------------------------------------------------- */
        $query->andFilterWhere(['CompMth' => $this->CompMth]);
        $query->andFilterWhere(['CompYr' => $this->CompYr]);
        $query->andFilterWhere(['BuildYr' => $this->BuildYr]);
        $query->andFilterWhere(['BuildMth' => $this->BuildMth]);
        $query->andFilterWhere(['CID' => $this->CID]);
        $query->andFilterWhere(['Make' => $this->Make]);
        $query->andFilterWhere(['Model' => $this->Model]);
        $query->andFilterWhere(['like', 'Variant', $this->Variant]);
        $query->andFilterWhere(['KM' => $this->KM]);
        $query->andFilterWhere(['Registration' => $this->Registration]);
        $query->andFilterWhere(['VIN' => $this->VIN]);
        $query->andFilterWhere(['sold_status' => $this->sold_status]);
        $query->andFilterWhere(['car_status' => $this->car_status]);

        return $dataProvider;
    }
}
