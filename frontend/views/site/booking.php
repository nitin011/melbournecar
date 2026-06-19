<?php

/** @var \common\models\Booking $model */
/** @var \common\models\Service[] $services */
/** @var \common\models\TimeSlot[] $timeSlots */
/** @var string $paypalClientId */
/** @var string $paypalCurrency */
/** @var bool $paypalConfigured */

use common\models\Booking;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

$this->title = 'Book Service | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'booking';
$this->params['seo'] = [
    'description' => 'Book your windshield chip repair or crack repair with C.A.R. Autoglass Repairs. Choose a one-hour slot and pay securely with PayPal.',
    'keywords' => 'book windshield repair, book chip repair, book crack repair, auto glass paypal checkout, windshield appointment booking',
    'ogImage' => Yii::getAlias('@web') . '/site-assets/images/hero.png',
];

$selectedService = $services[0] ?? null;
foreach ($services as $service) {
    if ((int) $service->id === (int) $model->service_id) {
        $selectedService = $service;
        break;
    }
}

$selectedSlot = $timeSlots[0] ?? null;
foreach ($timeSlots as $slot) {
    if ((int) $slot->id === (int) $model->time_slot_id) {
        $selectedSlot = $slot;
        break;
    }
}

$selectedPricingType = $model->pricing_type ?: Booking::PRICING_WHOLESALE;
$selectedPrice = '$' . number_format(Booking::priceForPricingType($selectedPricingType), 0);
$selectedPricingLabel = Booking::pricingOptions()[$selectedPricingType] ?? 'Trade';
$selectedDuration = $selectedService ? (int) $selectedService->duration_minutes . ' minutes' : '60 minutes';
$selectedSlotLabel = $selectedSlot ? $selectedSlot->label : 'Select a slot';
$checkoutAvailable = $paypalConfigured && $services && $timeSlots;

if ($checkoutAvailable) {
    $this->registerJsFile(
        'https://www.paypal.com/sdk/js?client-id=' . rawurlencode($paypalClientId) . '&currency=' . rawurlencode($paypalCurrency),
        ['position' => View::POS_HEAD]
    );
}
?>
<main>
    <section class="booking-hero creative-hero">
        <div class="hero-image">
            <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/hero.png" alt="Book an auto glass repair appointment online" title="Book windshield repair online">
        </div>
        <div class="hero-geometry"></div>
        <div class="container hero-stage">
            <span class="section-kicker reveal">Secure Booking</span>
            <h1 class="mega-title reveal">Book your chip or crack repair slot.</h1>
            <p class="hero-text reveal">Choose trade at $77 or retail at $110, reserve a one-hour slot, and complete payment with PayPal checkout.</p>
        </div>
    </section>

    <section class="booking-workspace">
        <div class="container">
            <form
                class="booking-form"
                id="secureBookingForm"
                action="<?= Url::to(['/site/create-paypal-order']) ?>"
                method="post"
                data-create-order-url="<?= Url::to(['/site/create-paypal-order']) ?>"
                data-capture-order-url="<?= Url::to(['/site/capture-paypal-order']) ?>"
                data-fail-order-url="<?= Url::to(['/site/fail-paypal-order']) ?>"
                data-failed-url="<?= Url::to(['/site/booking-failed']) ?>"
                data-paypal-configured="<?= $checkoutAvailable ? 'true' : 'false' ?>"
            >
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

                <?php if ($model->hasErrors()): ?>
                    <div class="alert alert-danger mb-4">Please review the highlighted booking details and submit again.</div>
                <?php endif; ?>

                <?php if (!$services || !$timeSlots): ?>
                    <div class="alert alert-danger mb-4">Booking is temporarily unavailable because active services or slots are missing in admin.</div>
                <?php endif; ?>

                <div class="row g-5">
                    <div class="col-lg-8">
                        <div class="booking-step reveal">
                            <div class="step-heading">
                                <span>Step 01</span>
                                <h2>Choose pricing</h2>
                            </div>
                            <div class="pricing-choice-grid">
                                <?php foreach (Booking::pricingOptions() as $pricingType => $pricingLabel): ?>
                                    <?php
                                    $isSelected = $selectedPricingType === $pricingType;
                                    $priceLabel = '$' . number_format(Booking::priceForPricingType($pricingType), 0);
                                    $pricingMeta = $pricingType === Booking::PRICING_WHOLESALE ? 'Trade partner rate' : 'Standard customer rate';
                                    $pricingNote = $pricingType === Booking::PRICING_WHOLESALE ? 'Best for trade and approved partner work.' : 'Best for direct one-off customer bookings.';
                                    ?>
                                    <label class="pricing-choice<?= $isSelected ? ' is-selected' : '' ?>">
                                        <input
                                            type="radio"
                                            name="Booking[pricing_type]"
                                            value="<?= Html::encode($pricingType) ?>"
                                            data-pricing-option
                                            data-pricing-label="<?= Html::encode($pricingLabel) ?>"
                                            data-pricing-price="<?= Html::encode($priceLabel) ?>"
                                            <?= $isSelected ? 'checked' : '' ?>
                                            required
                                        >
                                        <span class="pricing-choice-mark" aria-hidden="true"></span>
                                        <span class="pricing-choice-copy">
                                            <small><?= Html::encode($pricingMeta) ?></small>
                                            <strong><?= Html::encode($pricingLabel) ?></strong>
                                            <span><?= Html::encode($pricingNote) ?></span>
                                        </span>
                                        <em><?= Html::encode($priceLabel) ?></em>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="booking-step reveal">
                            <div class="step-heading">
                                <span>Step 02</span>
                                <h2>Choose a service</h2>
                            </div>
                            <div class="booking-service-grid">
                                <?php foreach ($services as $index => $service): ?>
                                    <?php
                                    $isSelected = $selectedService && (int) $selectedService->id === (int) $service->id;
                                    $durationLabel = (int) $service->duration_minutes . ' minutes';
                                    ?>
                                    <button
                                        class="booking-option<?= $isSelected || (!$selectedService && $index === 0) ? ' is-selected' : '' ?>"
                                        type="button"
                                        data-service-option
                                        data-service-id="<?= (int) $service->id ?>"
                                        data-service="<?= Html::encode($service->name) ?>"
                                        data-duration="<?= Html::encode($durationLabel) ?>"
                                    >
                                        <strong><?= Html::encode($service->name) ?></strong>
                                        <span><?= Html::encode($service->description ?: 'Professional windshield repair service') ?></span>
                                        <em>Repair service</em>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" name="Booking[service_id]" id="selectedServiceId" value="<?= $selectedService ? (int) $selectedService->id : '' ?>">
                        </div>

                        <div class="booking-step reveal">
                            <div class="step-heading">
                                <span>Step 03</span>
                                <h2>Select date and time slot</h2>
                            </div>
                            <div class="row g-4">
                                <div class="col-md-5">
                                    <label class="form-label" for="bookingDate">Preferred Date</label>
                                    <input class="form-control" type="date" id="bookingDate" name="Booking[appointment_date]" value="<?= Html::encode($model->appointment_date) ?>" required>
                                </div>
                                <div class="col-md-7">
                                    <label class="form-label">Available Time Slots</label>
                                    <div class="time-slot-grid">
                                        <?php foreach ($timeSlots as $index => $slot): ?>
                                            <?php $isSelected = $selectedSlot && (int) $selectedSlot->id === (int) $slot->id; ?>
                                            <button
                                                class="time-slot<?= $isSelected || (!$selectedSlot && $index === 0) ? ' is-selected' : '' ?>"
                                                type="button"
                                                data-slot-id="<?= (int) $slot->id ?>"
                                                data-slot="<?= Html::encode($slot->label) ?>"
                                                data-start-time="<?= Html::encode($slot->start_time) ?>"
                                            >
                                                <?= Html::encode($slot->label) ?>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="slot-empty-message d-none" id="slotEmptyMessage">
                                        No slots are available for the selected date. Please book for the next date.
                                    </div>
                                    <input type="hidden" name="Booking[time_slot_id]" id="selectedSlotId" value="<?= $selectedSlot ? (int) $selectedSlot->id : '' ?>">
                                </div>
                            </div>
                        </div>

                        <div class="booking-step reveal">
                            <div class="step-heading">
                                <span>Step 04</span>
                                <h2>Vehicle and customer details</h2>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="customerName">Full Name</label><input id="customerName" name="Booking[customer_name]" class="form-control" type="text" placeholder="Your name" value="<?= Html::encode($model->customer_name) ?>" required></div>
                                <div class="col-md-6"><label class="form-label" for="customerPhone">Phone Number</label><input id="customerPhone" name="Booking[phone]" class="form-control" type="tel" placeholder="Your phone" value="<?= Html::encode($model->phone) ?>" required></div>
                                <div class="col-md-6"><label class="form-label" for="customerEmail">Email Address</label><input id="customerEmail" name="Booking[email]" class="form-control" type="email" placeholder="Your email" value="<?= Html::encode($model->email) ?>"></div>
                                <div class="col-md-6"><label class="form-label" for="vehicleModel">Vehicle Model</label><input id="vehicleModel" name="Booking[vehicle]" class="form-control" type="text" placeholder="Car make / model / year" value="<?= Html::encode($model->vehicle) ?>" required></div>
                                <div class="col-md-6"><label class="form-label" for="serviceLocation">Service Preference</label><select id="serviceLocation" name="Booking[service_preference]" class="form-select" required><option<?= $model->service_preference === 'Workshop visit' ? ' selected' : '' ?>>Workshop visit</option><option<?= $model->service_preference === 'Mobile support request' ? ' selected' : '' ?>>Mobile support request</option><option<?= $model->service_preference === 'Need advice first' ? ' selected' : '' ?>>Need advice first</option></select></div>
                                <div class="col-md-6"><label class="form-label" for="glassPosition">Damage Type</label><select id="glassPosition" name="Booking[damage_type]" class="form-select" required><option<?= $model->damage_type === 'Windshield chip' ? ' selected' : '' ?>>Windshield chip</option><option<?= $model->damage_type === 'Windshield crack' ? ' selected' : '' ?>>Windshield crack</option><option<?= $model->damage_type === 'Not sure' ? ' selected' : '' ?>>Not sure</option></select></div>
                                <div class="col-12"><label class="form-label" for="damageNotes">Damage Notes</label><textarea id="damageNotes" name="Booking[notes]" class="form-control" rows="4" placeholder="Describe chip size or crack location"><?= Html::encode($model->notes) ?></textarea></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <aside class="booking-summary reveal">
                            <span class="section-kicker">Booking Summary</span>
                            <h2>Your appointment</h2>
                            <div class="summary-row"><span>Service</span><strong id="summaryService"><?= Html::encode($selectedService ? $selectedService->name : 'Select service') ?></strong></div>
                            <div class="summary-row"><span>Pricing</span><strong id="summaryPricing"><?= Html::encode($selectedPricingLabel) ?></strong></div>
                            <div class="summary-row"><span>Price</span><strong id="summaryPrice"><?= Html::encode($selectedPrice) ?></strong></div>
                            <div class="summary-row"><span>Duration</span><strong id="summaryDuration"><?= Html::encode($selectedDuration) ?></strong></div>
                            <div class="summary-row"><span>Time Slot</span><strong id="summarySlot"><?= Html::encode($selectedSlotLabel) ?></strong></div>
                            <div class="booking-note">
                                <strong>Secure checkout</strong>
                                <p>Booking is saved after PayPal creates the order. Payment completion confirms your appointment in your account.</p>
                            </div>

                            <?php if ($checkoutAvailable): ?>
                                <div id="paypal-button-container" class="paypal-button-container"></div>
                            <?php elseif (!$paypalConfigured): ?>
                                <div class="paypal-warning">PayPal credentials are not configured yet. Add sandbox or live credentials in the environment before taking payments.</div>
                                <button class="btn btn-brand w-100" type="button" disabled>PayPal Unavailable</button>
                            <?php else: ?>
                                <div class="paypal-warning">Checkout is unavailable until active services and slots are configured in admin.</div>
                                <button class="btn btn-brand w-100" type="button" disabled>Checkout Unavailable</button>
                            <?php endif; ?>

                            <div class="booking-success d-none" id="bookingSuccess"></div>
                        </aside>
                    </div>
                </div>
            </form>
        </div>
    </section>
</main>
