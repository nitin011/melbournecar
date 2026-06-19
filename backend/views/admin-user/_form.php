<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\models\Admin $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="admin-form">
    <div class="card card-modern shadow-sm">
        <div class="card-header-modern d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-person-plus-fill me-2"></i>
                <?= $model->isNewRecord ? 'Add New Admin' : 'Update Admin' ?>
            </h5>
        </div>

        <div class="card-body p-4">
            <?php $form = ActiveForm::begin([
                'options' => ['class' => 'needs-validation'],
                'enableClientValidation' => true,
            ]); ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <?= $form->field($model, 'username', [
                        'inputOptions' => ['class' => 'form-control form-control-lg rounded'],
                    ])->textInput(['maxlength' => true, 'placeholder' => 'Enter username'])->label('<i class="bi bi-person-circle me-1"></i> Username') ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'email', [
                        'inputOptions' => ['class' => 'form-control form-control-lg rounded'],
                    ])->textInput(['maxlength' => true, 'placeholder' => 'Enter email'])->label('<i class="bi bi-envelope-fill me-1 text-primary"></i> Email') ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'password_hash', [
                        'inputOptions' => ['class' => 'form-control form-control-lg rounded'],
                    ])->passwordInput(['maxlength' => true, 'placeholder' => 'Set password'])->label('<i class="bi bi-key-fill me-1 text-warning"></i> Password') ?>
                </div>
            </div>

            <div class="mt-4 text-end">
                <?= Html::a('<i class="bi bi-arrow-left-circle me-1"></i> Back', ['index'], ['class' => 'btn btn-outline-secondary me-2']) ?>
                <?= Html::submitButton(
                    '<i class="bi bi-save-fill me-1"></i> ' . ($model->isNewRecord ? 'Save Admin' : 'Update Admin'),
                    ['class' => 'btn btn-gradient fw-semibold px-4 shadow-sm']
                ) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
