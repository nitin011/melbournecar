<?php

use yii\helpers\Html;

$this->title = 'Website Under Maintenance | Melbourne Wholesale';
?>

<section class="maintenance-page">
    <div class="maintenance-box">

        <?= Html::img('@web/images/logo/logo-bn.png', [
            'alt' => 'Melbourne Wholesale',
            'class' => 'maintenance-logo',
        ]) ?>

        <div class="maintenance-kicker">System Upgrade In Progress</div>

        <h1 class="maintenance-title">Website Under Maintenance</h1>

        <p class="maintenance-text">
            We are currently upgrading our website to improve your experience.
            Melbourne Wholesale will be back online shortly.
        </p>

        <div class="maintenance-badge">
            We’ll be back soon
        </div>

    </div>
</section>