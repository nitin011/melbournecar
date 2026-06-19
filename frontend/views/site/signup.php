<?php

/** @var yii\web\View $this */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Create Account | Melbourne Wholesale';
$this->params['bodyPage'] = 'signup';
$this->params['seo'] = [
    'robots' => 'noindex, nofollow',
];
?>
<style>
.login-center-box {
    max-width: 820px;
    width: 100%;
    padding: 55px 60px;
    margin: 0 auto;
    border-radius: 22px;
    background: #ffffff;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.08);
}

.auth-page {
    padding: 80px 0;
}

.auth-page__right .section-title__title-custom {
    font-size: 58px;
    line-height: 1.08;
    white-space: nowrap;
}

@media (max-width: 991px) {
    .auth-page__right .section-title__title-custom {
        font-size: 46px;
        white-space: normal;
    }
}

@media (max-width: 576px) {
    .login-center-box {
        padding: 35px 24px;
    }

    .auth-page {
        padding: 50px 0;
    }

    .auth-page__right .section-title__title-custom {
        font-size: 34px;
    }
}
</style>

<section class="page-header auth-page-header">
    <div class="page-header__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/wholesale-cars-page-header.jpg);"></div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Create Account</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= Yii::$app->homeUrl ?>">Home</a></li>
                    <li><span class="icon-arrow-left"></span></li>
                    <li>Sign Up</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="contact-page auth-page">
    <div class="container">
       <div class="row align-items-center justify-content-center">

    <div class="col-xl-10 col-lg-10 col-md-10 mx-auto">
        <div class="contact-page__right auth-page__right login-center-box">
               
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">New Customer</span>
                        </div>
                        <h2 class="section-title__title section-title__title-custom title-animation">Register Your Account</h2>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'form-signup',
                        'options' => ['class' => 'contact-page__form auth-form'],
                        'fieldConfig' => [
                            'template' => "{input}\n{error}",
                            'errorOptions' => ['class' => 'invalid-feedback d-block'],
                        ],
                    ]); ?>
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Username']) ?>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Email Address']) ?>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Password']) ?>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="contact-page__btn-box">
                                <?= Html::submitButton('Create Account <span class="icon-paper-plan"></span>', [
                                    'class' => 'thm-btn contact-page__btn',
                                    'name' => 'signup-button',
                                    'encode' => false,
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>

                    <div class="auth-page__links">
                        <span>Already registered?</span>
                        <a href="<?= Url::to(['/site/login']) ?>">Login here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
