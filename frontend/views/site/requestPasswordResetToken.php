<?php

/** @var yii\web\View $this */
/** @var \frontend\models\PasswordResetRequestForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Forgot Password | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'login';
$this->params['seo'] = [
    'description' => 'Request a secure password reset link for your C.A.R. Autoglass Repairs customer account.',
    'keywords' => 'forgot password, reset customer account, account recovery',
    'robots' => 'noindex, nofollow',
];
?>

<main class="auth-shell">
    <section class="auth-panel password-reset-panel">
        <div class="auth-art">
            <span class="section-kicker">Account Recovery</span>
            <h1>Reset access to your repair account.</h1>
            <p>Enter the email used for your C.A.R. account. We will send a secure password reset link so you can get back to bookings and payment history.</p>
            <div class="auth-proof">
                <span>Secure reset link</span>
                <span>Customer accounts only</span>
                <span>Fast recovery</span>
            </div>
        </div>

        <div class="auth-card">
            <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/logo.png" alt="C.A.R. Autoglass Repairs logo" title="Password reset request">
            <h2>Forgot Password</h2>
            <p>We’ll email you a one-time link to create a new password.</p>

            <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form', 'options' => ['class' => 'stacked-form']]); ?>
                <?= $form->field($model, 'email')->textInput([
                    'autofocus' => true,
                    'placeholder' => 'you@example.com',
                    'autocomplete' => 'email',
                ]) ?>

                <?= Html::submitButton('Send Reset Link', ['class' => 'btn btn-brand w-100']) ?>
            <?php ActiveForm::end(); ?>

            <div class="auth-links">
                <a href="<?= Url::to(['/site/login']) ?>">Back to login</a>
                <a href="<?= Url::to(['/site/signup']) ?>">Create account</a>
            </div>
        </div>
    </section>
</main>
