<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use common\models\Booking;
use common\components\InvoiceService;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Booking History | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'account';
$bookings = $dataProvider->getModels();
?>
<main class="account-shell">
    <section class="account-hero compact">
        <div class="container">
            <div class="account-hero-card">
                <div>
                    <span class="section-kicker">History</span>
                    <h1>Your bookings.</h1>
                    <p>Review chip and crack repair requests, appointment slots, and payment status.</p>
                </div>
                <a class="btn btn-brand" href="<?= Url::to(['/site/booking']) ?>">Book Again</a>
            </div>
        </div>
    </section>

    <section class="account-workspace">
        <div class="container">
            <?= $this->render('_tabs') ?>

            <div class="account-card">
                <?php if ($bookings): ?>
                    <div class="history-list detailed">
                        <?php foreach ($bookings as $booking): ?>
                            <article class="history-card">
                                <div>
                                    <strong><?= Html::encode($booking->service_type) ?></strong>
                                    <span><?= Html::encode($booking->vehicle) ?></span>
                                    <small><?= Html::encode($booking->getPricingLabel()) ?> - $<?= number_format((float) $booking->price, 2) ?>, <?= Html::encode($booking->damage_type) ?>, <?= Html::encode($booking->service_preference) ?></small>
                                </div>
                                <div>
                                    <strong><?= Html::encode($booking->appointment_date) ?></strong>
                                    <span><?= Html::encode($booking->appointment_time) ?></span>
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

                    <?= LinkPager::widget(['pagination' => $dataProvider->pagination, 'options' => ['class' => 'pagination account-pagination']]) ?>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>No booking history yet</h3>
                        <p>Once your PayPal checkout is complete, bookings will be saved here automatically.</p>
                        <a class="btn btn-brand" href="<?= Url::to(['/site/booking']) ?>">Book Service</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
