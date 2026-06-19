<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\CarInfoSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="car-info-search card p-4 shadow-sm mb-4">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => ['data-pjax' => 1, 'class' => 'row g-3'],
    ]); ?>

    <h5 class="fw-bold mb-3"><i class="bi bi-search text-primary"></i> Filter Cars</h5>

    <div class="col-md-3">
        <?= $form->field($model, 'Make')->textInput(['placeholder' => 'e.g. Toyota']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'Model')->textInput(['placeholder' => 'e.g. Corolla']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'Variant')->textInput(['placeholder' => 'e.g. Hybrid GX']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'BuildYr')->textInput(['placeholder' => 'e.g. 2021']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'Fuel')->textInput(['placeholder' => 'e.g. Petrol']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'Transmission')->textInput(['placeholder' => 'e.g. Automatic']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'KM')->textInput(['placeholder' => 'e.g. 40000']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'FinalPrice')->textInput(['placeholder' => 'e.g. 20000']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'Ext_Colour')->textInput(['placeholder' => 'e.g. White']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'Int_Colour')->textInput(['placeholder' => 'e.g. Black']) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'sold_status')->dropDownList(
            ['' => 'Any', 0 => 'Available', 1 => 'Sold'],
            ['class' => 'form-select']
        ) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($model, 'car_status')->dropDownList(
            ['' => 'Any', 1 => 'Active', 0 => 'Inactive'],
            ['class' => 'form-select']
        ) ?>
    </div>

    <div class="col-md-12">
        <?= $form->field($model, 'status')->textInput(['placeholder' => 'e.g. Published']) ?>
    </div>

    <div class="form-group mt-3 text-center">
        <?= Html::submitButton('<i class="bi bi-funnel"></i> Search', ['class' => 'btn btn-primary me-2']) ?>
        <?= Html::a('<i class="bi bi-arrow-counterclockwise"></i> Reset', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
