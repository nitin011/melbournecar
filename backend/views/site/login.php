<?php
/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

/** @var \common\models\LoginForm $model */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
?>
<section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">


                <div class="card mb-3">

                    <div class="card-body">
                        <div class="d-flex justify-content-center py-4">
                            <a href="index.html" class="logo d-flex align-items-center w-auto">
                                <img src="<?= Yii::$app->request->baseUrl ?>/img/logo.png" class="login-logo" alt="">
                            </a>
                        </div><!-- End Logo -->

                        <div class="pt-2 pb-2">
                            <h5 class="card-title text-center pb-0 fs-4">Secure Access Starts Here</h5>
                        </div>

                        <?php $form = ActiveForm::begin(['id' => 'login-form', 'class' => 'row g-3 needs-validation']); ?>

                        <div class="col-md-12 mt-3 mb-3">
                            <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
                        </div>


                        <div class="col-md-12 mt-3 mb-3">
                            <?= $form->field($model, 'password')->passwordInput() ?>
                        </div>

                        <div class="col-12">
                            <?= Html::submitButton('Login', ['class' => 'btn btn-primary w-100', 'name' => 'login-button']) ?>
                        </div>

                        <?php ActiveForm::end(); ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

</section>
