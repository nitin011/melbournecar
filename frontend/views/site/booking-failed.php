<?php

/** @var yii\web\View $this */
/** @var \common\models\Booking|null $booking */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Booking Payment Failed | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'booking';
$this->params['seo'] = [
    'description' => 'The repair booking payment was not completed. Return to booking to try again.',
    'keywords' => 'booking failed, payment failed, repair checkout failed',
    'robots' => 'noindex, nofollow',
];
?>
<main class="result-shell failed-result">
    <section class="result-card">
        <span class="result-icon">!</span>
        <span class="section-kicker">Payment Not Completed</span>
        <h1>Your booking was not confirmed.</h1>
        <p>The PayPal window was closed or the payment could not be completed. We marked this order as failed so your account history stays clear.</p>

        <?php if ($booking): ?>
            <div class="result-summary">
                <div><span>Booking ID</span><strong>#<?= (int) $booking->id ?></strong></div>
                <div><span>Service</span><strong><?= Html::encode($booking->service_type) ?></strong></div>
                <div><span>Pricing</span><strong><?= Html::encode($booking->getPricingLabel()) ?> - $<?= number_format((float) $booking->price, 2) ?></strong></div>
                <div><span>Appointment</span><strong><?= Html::encode($booking->appointment_date) ?> at <?= Html::encode($booking->appointment_time) ?></strong></div>
                <div><span>Status</span><strong><?= Html::encode($booking->payment_status) ?></strong></div>
            </div>
        <?php endif; ?>

        <div class="result-actions">
            <a class="btn btn-brand" href="<?= Url::to(['/account/bookings']) ?>">Go to Booking Listing</a>
            <a class="btn btn-ghost-dark" href="<?= Url::to(['/site/index']) ?>">Go to Home</a>
        </div>
    </section>
</main>
