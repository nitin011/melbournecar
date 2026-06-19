<?php

use yii\helpers\Html;
use yii\helpers\Url;

$current = Yii::$app->controller->action->id;
$items = [
    'index' => ['label' => 'Dashboard', 'url' => ['/account/index']],
    'profile' => ['label' => 'Profile', 'url' => ['/account/profile']],
    'bookings' => ['label' => 'Bookings', 'url' => ['/account/bookings']],
    'payments' => ['label' => 'Payments', 'url' => ['/account/payments']],
];
?>
<nav class="account-tabs" aria-label="Account sections">
    <?php foreach ($items as $id => $item): ?>
        <a class="<?= $current === $id ? 'active' : '' ?>" href="<?= Url::to($item['url']) ?>"><?= Html::encode($item['label']) ?></a>
    <?php endforeach; ?>
</nav>
