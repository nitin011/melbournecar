<?php

/** @var yii\web\View $this */
/** @var \frontend\models\ResetPasswordForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Url;

$this->title = 'Reset Password | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'login';
$this->params['seo'] = [
    'description' => 'Reset the password for your C.A.R. Autoglass Repairs customer account using a secure token-based process.',
    'keywords' => 'reset password, secure password reset, account password change',
    'robots' => 'noindex, nofollow',
];
?>

<main class="auth-shell">
    <section class="auth-panel password-reset-panel">
        <div class="auth-art">
            <span class="section-kicker">Secure Reset</span>
            <h1>Create a new customer password.</h1>
            <p>Choose a new password for your C.A.R. customer account. After saving, you’ll be taken back to login.</p>
            <div class="auth-proof">
                <span>Token verified</span>
                <span>Password confirmation</span>
                <span>Account protected</span>
            </div>
        </div>

        <div class="auth-card">
            <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/logo.png" alt="C.A.R. Autoglass Repairs logo" title="Reset customer password">
            <h2>Reset Password</h2>
            <p>Enter and confirm your new password below.</p>

            <?php $form = ActiveForm::begin(['id' => 'reset-password-form', 'options' => ['class' => 'stacked-form']]); ?>
                <?= $form->field($model, 'password')->passwordInput([
                    'autofocus' => true,
                    'placeholder' => 'New password',
                    'autocomplete' => 'new-password',
                ]) ?>
                <?= $form->field($model, 'confirm_password')->passwordInput([
                    'placeholder' => 'Confirm new password',
                    'autocomplete' => 'new-password',
                ]) ?>

                <?= Html::submitButton('Save New Password', ['class' => 'btn btn-brand w-100']) ?>
            <?php ActiveForm::end(); ?>

            <div class="auth-links">
                <a href="<?= Url::to(['/site/login']) ?>">Back to login</a>
            </div>
        </div>
    </section>
</main>
