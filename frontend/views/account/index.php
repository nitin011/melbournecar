<?php

/** @var yii\web\View $this */
/** @var \common\models\Booking[] $recentBookings */
/** @var int $bookingCount */
/** @var int $paymentCount */
/** @var float $paidTotal */

use common\models\Booking;
use common\components\InvoiceService;
use yii\helpers\Html;
use yii\helpers\Url;

$user = Yii::$app->user->identity;
$this->title = 'My Account | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'account';
?>
<main class="account-shell">
    <section class="account-hero">
        <div class="container">
            <div class="account-hero-card">
                <img src="<?= Html::encode($user->getProfileImageUrl()) ?>" alt="<?= Html::encode($user->getDisplayName()) ?>">
                <div>
                    <span class="section-kicker">Customer Account</span>
                    <h1>Hello, <?= Html::encode($user->getDisplayName()) ?>.</h1>
                    <p>Manage your repair bookings, payment records, and profile details from one place.</p>
                </div>
                <a class="btn btn-brand" href="<?= Url::to(['/site/booking']) ?>">Book Service</a>
            </div>
        </div>
    </section>

    <section class="account-workspace">
        <div class="container">
            <?= $this->render('_tabs') ?>

            <div class="account-stats">
                <div><span>Total Bookings</span><strong><?= (int) $bookingCount ?></strong></div>
                <div><span>Payment Records</span><strong><?= (int) $paymentCount ?></strong></div>
                <div><span>Paid Total</span><strong>$<?= number_format($paidTotal, 2) ?></strong></div>
            </div>

            <div class="account-card">
                <div class="account-card-heading">
                    <div>
                        <span class="section-kicker">Recent Activity</span>
                        <h2>Latest bookings</h2>
                    </div>
                    <a class="mini-link dark" href="<?= Url::to(['/account/bookings']) ?>">View all</a>
                </div>

                <?php if ($recentBookings): ?>
                    <div class="history-list">
                        <?php foreach ($recentBookings as $booking): ?>
                            <article class="history-card">
                                <div>
                                    <strong><?= Html::encode($booking->service_type) ?></strong>
                                    <span><?= Html::encode($booking->getPricingLabel()) ?> - $<?= number_format((float) $booking->price, 2) ?>, <?= Html::encode($booking->appointment_date) ?> at <?= Html::encode($booking->appointment_time) ?></span>
                                </div>
                                <div>
                                    <span class="status-pill is-<?= Html::encode($booking->status) ?>"><?= Html::encode(Booking::statusOptions()[$booking->status] ?? $booking->status) ?></span>
                                    <span class="status-pill is-<?= Html::encode($booking->payment_status) ?>"><?= Html::encode(Booking::paymentStatusOptions()[$booking->payment_status] ?? $booking->payment_status) ?></span>
                                    <?php if ($booking->payment_status === Booking::PAYMENT_PAID): ?>
                                        <a class="invoice-download-btn" href="<?= Url::to(['/account/invoice', 'id' => $booking->id]) ?>"><?= InvoiceService::downloadIcon() ?><span>Invoice</span></a>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>No bookings yet</h3>
                        <p>Your confirmed chip and crack repair appointments will appear here after checkout.</p>
                        <a class="btn btn-brand" href="<?= Url::to(['/site/booking']) ?>">Book First Service</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
