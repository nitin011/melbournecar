<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\CarInfo $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="car-info-form card shadow-sm p-4">

    <?php $form = ActiveForm::begin(['options' => ['class' => 'row g-3']]); ?>

    <h5 class="fw-bold mb-3"><i class="bi bi-car-front-fill text-primary"></i> Vehicle Details</h5>
    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'Make')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Model')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Variant')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Series')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'MY')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Registration')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'RegExpiry')->textInput(['type' => 'datetime-local']) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'KM')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Seats')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Doors')->textInput() ?></div>
    </div>

    <hr>

    <h5 class="fw-bold mb-3"><i class="bi bi-gear-wide-connected text-success"></i> Engine & Build</h5>
    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'EngineNo')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'VIN')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'BuildMth')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'BuildYr')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Cylinders')->textInput() ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Litres')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Drive')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Fuel')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Transmission')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Body')->textInput(['maxlength' => true]) ?></div>
    </div>

    <hr>

    <h5 class="fw-bold mb-3"><i class="bi bi-palette-fill text-warning"></i> Appearance</h5>
    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'Ext_Colour')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Int_Colour')->textInput(['maxlength' => true]) ?></div>
    </div>

    <hr>

    <h5 class="fw-bold mb-3"><i class="bi bi-cash-stack text-danger"></i> Pricing & Sale</h5>
    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'FinalPrice')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Ccy')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'sold_status')->dropDownList([0 => 'Available', 1 => 'Sold']) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'car_status')->dropDownList([1 => 'Active', 0 => 'Inactive']) ?></div>
    </div>

    <hr>

    <h5 class="fw-bold mb-3"><i class="bi bi-tools text-info"></i> Condition & History</h5>
    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'Conditions')->textInput() ?></div>
        <div class="col-md-6"><?= $form->field($model, 'ServiceHistory')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'SpareKey')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Traded')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Reconditioning')->textInput() ?></div>
        <div class="col-md-6"><?= $form->field($model, 'ReconditioningTxt')->textarea(['rows' => 3]) ?></div>
    </div>

    <hr>

    <h5 class="fw-bold mb-3"><i class="bi bi-card-text text-secondary"></i> Descriptions & Notes</h5>
    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'Description')->textarea(['rows' => 4]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'Notes')->textarea(['rows' => 4]) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'URL')->textarea(['rows' => 2]) ?></div>
    </div>

    <hr>

    <h5 class="fw-bold mb-3"><i class="bi bi-calendar2-check text-success"></i> Other Details</h5>
    <div class="row">
        <div class="col-md-6"><?= $form->field($model, 'EntryDate')->textInput(['type' => 'datetime-local']) ?></div>
        <div class="col-md-6"><?= $form->field($model, 'CID')->textInput() ?></div>
        <div class="col-md-6"><?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?></div>
    </div>

    <div class="form-group mt-4 text-center">
        <?= Html::submitButton('<i class="bi bi-save"></i> Save Car Info', ['class' => 'btn btn-success px-4']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
