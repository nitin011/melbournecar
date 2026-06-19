<?php

/** @var yii\web\View $this */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Customer Login | Melbourne Wholesale';
$this->params['bodyPage'] = 'login';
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

    .auth-page__right .section-title__title-custom {
        font-size: 34px;
    }
}
</style>

<section class="page-header auth-page-header">
    <div class="page-header__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/wholesale-cars-page-header.jpg);"></div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Customer Login</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= Yii::$app->homeUrl ?>">Home</a></li>
                    <li><span class="icon-arrow-left"></span></li>
                    <li>Login</li>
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
                            <span class="section-title__tagline">Welcome Back</span>
                        </div>
                        <h2 class="section-title__title section-title__title-custom title-animation">Login to Your Account</h2>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'options' => ['class' => 'contact-page__form auth-form'],
                        'fieldConfig' => [
                            'template' => "{input}\n{error}",
                            'errorOptions' => ['class' => 'invalid-feedback d-block'],
                        ],
                    ]); ?>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Username or email']) ?>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Password']) ?>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="auth-form__row">
                                <?= $form->field($model, 'rememberMe', [
                                    'template' => "<div class=\"auth-check\">{input} {label}</div>\n{error}",
                                ])->checkbox(['label' => 'Remember me'], false) ?>
                                <a href="<?= Url::to(['/site/request-password-reset']) ?>">Forgot password?</a>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="contact-page__btn-box">
                                <?= Html::submitButton('Login <span class="icon-paper-plan"></span>', [
                                    'class' => 'thm-btn contact-page__btn',
                                    'name' => 'login-button',
                                    'encode' => false,
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>

                    <div class="auth-page__links">
                        <span>New here?</span>
                        <a href="<?= Url::to(['/site/signup']) ?>">Create an account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
