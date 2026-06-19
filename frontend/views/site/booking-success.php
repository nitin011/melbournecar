<?php

/** @var yii\web\View $this */
/** @var \common\models\Booking|null $booking */

use yii\helpers\Html;
use common\components\InvoiceService;
use yii\helpers\Url;

$this->title = 'Booking Confirmed | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'booking';
$this->params['seo'] = [
    'description' => 'Your C.A.R. Autoglass Repairs booking has been confirmed successfully.',
    'keywords' => 'booking confirmed, repair booking success',
    'robots' => 'noindex, nofollow',
];
?>
<main class="result-shell success-result">
    <section class="result-card">
        <span class="result-icon">OK</span>
        <span class="section-kicker">Payment Successful</span>
        <h1>Your booking is confirmed.</h1>
        <p>Thank you. Your PayPal payment was completed and your chip or crack repair appointment is now saved in your account.</p>

        <?php if ($booking): ?>
            <div class="result-summary">
                <div><span>Booking ID</span><strong>#<?= (int) $booking->id ?></strong></div>
                <div><span>Service</span><strong><?= Html::encode($booking->service_type) ?></strong></div>
                <div><span>Pricing</span><strong><?= Html::encode($booking->getPricingLabel()) ?></strong></div>
                <div><span>Appointment</span><strong><?= Html::encode($booking->appointment_date) ?> at <?= Html::encode($booking->appointment_time) ?></strong></div>
                <div><span>Paid</span><strong>$<?= number_format((float) $booking->price, 2) ?></strong></div>
            </div>
        <?php endif; ?>

        <div class="result-actions">
            <a class="btn btn-brand" href="<?= Url::to(['/account/bookings']) ?>">Go to Booking Listing</a>
            <?php if ($booking && $booking->payment_status === \common\models\Booking::PAYMENT_PAID): ?>
                <a class="btn invoice-download-hero" href="<?= Url::to(['/account/invoice', 'id' => $booking->id]) ?>"><?= InvoiceService::downloadIcon() ?><span>Invoice</span></a>
            <?php endif; ?>
            <a class="btn btn-ghost-dark" href="<?= Url::to(['/site/index']) ?>">Go to Home</a>
        </div>
    </section>
</main>
