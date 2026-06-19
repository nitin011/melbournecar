<?php

/** @var yii\web\View $this */
/** @var \common\models\User $model */
/** @var yii\bootstrap5\ActiveForm $form */

use common\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'My Profile | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'account';
?>
<main class="account-shell">
    <section class="account-hero compact">
        <div class="container">
            <div class="account-hero-card">
                <img src="<?= Html::encode($model->getProfileImageUrl()) ?>" alt="<?= Html::encode($model->getDisplayName()) ?>">
                <div>
                    <span class="section-kicker">Profile</span>
                    <h1>Manage your details.</h1>
                    <p>These details pre-fill your booking form and help the repair team contact you quickly.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="account-workspace">
        <div class="container">
            <?= $this->render('_tabs') ?>

            <div class="account-card profile-card">
                <?php $form = ActiveForm::begin(['id' => 'profile-form', 'options' => ['enctype' => 'multipart/form-data', 'class' => 'stacked-form']]); ?>
                    <div class="profile-grid">
                        <div class="profile-preview">
                            <img src="<?= Html::encode($model->getProfileImageUrl()) ?>" alt="<?= Html::encode($model->getDisplayName()) ?>">
                            <strong><?= Html::encode($model->getDisplayName()) ?></strong>
                            <span><?= Html::encode($model->email) ?></span>
                            <?= $form->field($model, 'profilePicFile')->fileInput(['accept' => 'image/jpeg,image/png,image/webp'])->hint('JPG, PNG, or WEBP up to 2MB.') ?>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6"><?= $form->field($model, 'full_name')->textInput(['maxlength' => true]) ?></div>
                            <div class="col-md-6"><?= $form->field($model, 'mobile')->textInput(['maxlength' => true]) ?></div>
                            <div class="col-md-6"><?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?></div>
                            <div class="col-md-6"><?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?></div>
                            <div class="col-md-6"><?= $form->field($model, 'gender')->dropDownList(User::genderOptions(), ['prompt' => 'Select gender']) ?></div>
                            <div class="col-md-6"><?= $form->field($model, 'dob')->textInput(['type' => 'date']) ?></div>
                            <div class="col-12">
                                <?= Html::submitButton('Save Profile', ['class' => 'btn btn-brand']) ?>
                            </div>
                        </div>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </section>
</main>
