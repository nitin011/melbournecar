<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\User $user */
?>

<p>Hello Admin,</p>

<p>A new user <strong><?= Html::encode($user->username) ?></strong> has verified their email.</p>

<p>Please review and approve their account from the admin panel.</p>

<p>Thank you,<br><?= Html::encode(Yii::$app->name) ?> Team</p>