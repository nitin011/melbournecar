<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use common\models\Payment;
use common\components\InvoiceService;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\LinkPager;

$this->title = 'Payment History | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'account';
$payments = $dataProvider->getModels();
?>
<main class="account-shell">
    <section class="account-hero compact">
        <div class="container">
            <div class="account-hero-card">
                <div>
                    <span class="section-kicker">Payments</span>
                    <h1>Your payment records.</h1>
                    <p>Track PayPal checkout attempts, paid repairs, and transaction references.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="account-workspace">
        <div class="container">
            <?= $this->render('_tabs') ?>

            <div class="account-card">
                <?php if ($payments): ?>
                    <div class="history-list detailed">
                        <?php foreach ($payments as $payment): ?>
                            <?php
                            $bookingService = $payment->booking ? $payment->booking->service_type : 'Repair booking';
                            $providerLabel = Payment::providerOptions()[$payment->provider] ?? $payment->provider;
                            ?>
                            <article class="history-card payment-card">
                                <div>
                                    <strong><?= Html::encode($bookingService) ?></strong>
                                    <span><?= Html::encode($payment->method ?: $providerLabel) ?></span>
                                    <?php if ($payment->transaction_id || $payment->provider_order_id): ?>
                                        <small><?= Html::encode($payment->transaction_id ?: $payment->provider_order_id) ?></small>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <strong>$<?= number_format((float) $payment->amount, 2) ?></strong>
                                    <span><?= Html::encode($payment->currency) ?></span>
                                </div>
                                <div>
                                    <span class="status-pill is-<?= Html::encode($payment->status) ?>"><?= Html::encode(Payment::statusOptions()[$payment->status] ?? $payment->status) ?></span>
                                    <span><?= $payment->paid_at ? Yii::$app->formatter->asDatetime($payment->paid_at) : Yii::$app->formatter->asDatetime($payment->created_at) ?></span>
                                    <?php if ($payment->status === Payment::STATUS_PAID && $payment->booking): ?>
                                        <a class="invoice-download-btn" href="<?= Url::to(['/account/invoice', 'id' => $payment->booking_id]) ?>"><?= InvoiceService::downloadIcon() ?><span>Invoice</span></a>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?= LinkPager::widget(['pagination' => $dataProvider->pagination, 'options' => ['class' => 'pagination account-pagination']]) ?>
                <?php else: ?>
                    <div class="empty-state">
                        <h3>No payment history yet</h3>
                        <p>PayPal payment records will appear here after your first booking checkout.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
