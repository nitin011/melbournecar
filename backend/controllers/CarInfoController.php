<?php

namespace backend\controllers;

use Yii;
use backend\models\CarInfo;
use backend\models\CarInfoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/**
 * CarInfoController implements the CRUD actions for CarInfo model.
 */
class CarInfoController extends Controller {

    /**
     * {@inheritdoc}
     */
    public function behaviors() {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all CarInfo models.
     * @return mixed
     */
    public function actionIndex() {
        $searchModel = new CarInfoSearch();
        $dataProvider = $searchModel->backsearch($this->request->queryParams);

        // ✅ Dropdown data for filters
        $makeList = ArrayHelper::map(
                CarInfo::find()
                        ->select('Make')
                        //->where(['car_status' => 1])
                        ->andWhere(['not', ['Make' => null]])
                        ->distinct()
                        ->orderBy('Make')
                        ->asArray()
                        ->all(),
                'Make',
                'Make'
        );

        $modelList = ArrayHelper::map(
                CarInfo::find()
                        ->select('Model')
                        //->where(['car_status' => 1])
                        ->andWhere(['not', ['Model' => null]])
                        ->distinct()
                        ->orderBy('Model')
                        ->asArray()
                        ->all(),
                'Model',
                'Model'
        );

        return $this->render('index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'makeList' => $makeList,
                    'modelList' => $modelList,
        ]);
    }

    /**
     * Exports the admin car list as an Excel-compatible file.
     *
     * The current search/filter query params are reused so the export matches
     * the car list the admin is viewing.
     *
     * @return \yii\web\Response
     */
    public function actionExportExcel() {
        $searchModel = new CarInfoSearch();
        $dataProvider = $searchModel->backsearch($this->request->queryParams);
        $dataProvider->pagination = false;

        $columns = [
            'CID' => 'Car ID',
            'Make' => 'Make',
            'Model' => 'Model',
            'Variant' => 'Variant',
            'Series' => 'Series',
            'Body' => 'Body',
            'BuildMth' => 'Build Month',
            'BuildYr' => 'Build Year',
            'CompMth' => 'Compliance Month',
            'CompYr' => 'Compliance Year',
            'Registration' => 'Registration',
            'VIN' => 'VIN',
            'EngineNo' => 'Engine Number',
            'KM' => 'Kilometers',
            'Fuel' => 'Fuel',
            'Transmission' => 'Transmission',
            'Drive' => 'Drive',
            'Ext_Colour' => 'Exterior Colour',
            'Int_Colour' => 'Interior Colour',
            'Doors' => 'Doors',
            'Seats' => 'Seats',
            'Cylinders' => 'Cylinders',
            'FinalPrice' => 'Final Price',
            'RegExpiry' => 'Registration Expiry',
            'sold_status' => 'Sold Status',
            'car_status' => 'Car Status',
            'EntryDate' => 'Entry Date',
        ];

        $content = $this->renderExcelTable($dataProvider->getModels(), $columns);
        $fileName = 'car-list-' . date('Y-m-d-His') . '.xls';

        return Yii::$app->response->sendContentAsFile($content, $fileName, [
                    'mimeType' => 'application/vnd.ms-excel',
                    'inline' => false,
        ]);
    }

    /**
     * Displays a single CarInfo model.
     * @param int $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionView($id) {
        return $this->render('view', [
                    'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new CarInfo model.
     * @return mixed
     */
    public function actionCreate() {
        $model = new CarInfo();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Car information added successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
                    'model' => $model,
        ]);
    }

    /**
     * Updates an existing CarInfo model.
     * @param int $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionUpdate($id) {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Car information updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Deletes an existing CarInfo model.
     * @param int $id
     * @return mixed
     * @throws NotFoundHttpException
     */
    public function actionDelete($id) {
        $this->findModel($id)->delete();

        Yii::$app->session->setFlash('success', 'Car information deleted.');
        return $this->redirect(['index']);
    }

    /**
     * Finds the CarInfo model based on its primary key value.
     * @param int $id
     * @return CarInfo the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id) {
        if (($model = CarInfo::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested car information does not exist.');
    }

    public function actionToggleSold($id) {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = $this->findModel($id);
        $model->sold_status = !$model->sold_status;

        if ($model->save(false)) {
            return ['success' => true, 'status' => $model->sold_status];
        }

        return ['success' => false];
    }

    public function actionToggleCar($id) {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $model = $this->findModel($id);
        $model->car_status = !$model->car_status;

        if ($model->save(false)) {
            return ['success' => true, 'status' => $model->car_status];
        }

        return ['success' => false];
    }

    /**
     * Builds a simple HTML table that Excel can open as an .xls file.
     *
     * @param CarInfo[] $models
     * @param array $columns
     * @return string
     */
    private function renderExcelTable(array $models, array $columns) {
        $rows = [];
        $rows[] = '<html><head><meta charset="UTF-8"></head><body>';
        $rows[] = '<table border="1">';
        $rows[] = '<thead><tr>';

        foreach ($columns as $label) {
            $rows[] = '<th style="background:#111;color:#fff;">' . Html::encode($label) . '</th>';
        }

        $rows[] = '</tr></thead><tbody>';

        foreach ($models as $model) {
            $rows[] = '<tr>';

            foreach ($columns as $attribute => $label) {
                $value = $model->{$attribute};

                if ($attribute === 'sold_status') {
                    $value = $model->sold_status ? 'Sold' : 'Available';
                }

                if ($attribute === 'car_status') {
                    $value = $model->car_status ? 'Active' : 'Inactive';
                }

                $rows[] = '<td style="mso-number-format:\@;">' . Html::encode((string) $value) . '</td>';
            }

            $rows[] = '</tr>';
        }

        $rows[] = '</tbody></table></body></html>';

        return implode("\n", $rows);
    }
}
