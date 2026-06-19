<?php
$this->title = 'C.A.R. Autoglass Repairs | Windshield Chip & Crack Repair';
$this->params['bodyPage'] = 'home';
$this->params['seo'] = [
    'description' => 'C.A.R. Autoglass Repairs offers windshield chip repair and crack repair with $77 trade and $110 retail pricing, modern design, and easy online booking.',
    'keywords' => 'windshield chip repair, windshield crack repair, car glass repair, auto glass repairs, online repair booking, windshield repair service',
    'ogImage' => Yii::getAlias('@web') . '/site-assets/images/hero.png',
];
$this->registerCss(<<<CSS
@media (max-width: 767px) {
    .home-hero.creative-hero {
        min-height: 0 !important;
        height: auto !important;
        padding: 0 0 42px !important;
        display: block !important;
        overflow: hidden !important;
    }

    .home-hero .hero-stage {
        min-height: 0 !important;
        height: auto !important;
        padding-top: 118px !important;
        padding-bottom: 0 !important;
    }

    .home-hero .row {
        --bs-gutter-y: 0 !important;
    }

    .home-hero .col-lg-5,
    .home-hero .diagnostic-card,
    .home-hero .hero-ticker {
        display: none !important;
    }

    .home-hero .section-kicker {
        margin-bottom: 18px !important;
    }

    .home-hero .mega-title {
        margin-bottom: 18px !important;
    }

    .home-hero .hero-text {
        margin-bottom: 24px !important;
    }

    .home-hero .hero-actions {
        margin: 0 !important;
        padding: 0 !important;
    }

    .home-hero .hero-actions .btn {
        width: 100% !important;
    }
}
CSS);
?>
<main>
    <section class="home-hero creative-hero">
      <div class="hero-image">
        <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/hero.png" alt="Technician repairing a windshield for chip and crack repair service" title="Windshield chip and crack repair service">
      </div>
      <div class="hero-geometry"></div>
      <div class="container hero-stage">
        <div class="row align-items-center g-5">
          <div class="col-lg-7">
            <span class="section-kicker reveal">Auto Repair Glass Studio</span>
            <h1 class="mega-title reveal">Glass repair that feels fast, premium, and road-ready.</h1>
            <p class="hero-text reveal">We focus on precise windshield chip and crack repairs with $77 trade and $110 retail pricing in one modern service experience.</p>
            <div class="hero-actions reveal">
              <a href="<?= \yii\helpers\Url::to(['/site/booking']) ?>" class="btn btn-brand">Book A Time Slot</a>
              <a href="<?= \yii\helpers\Url::to(['/site/services']) ?>" class="btn btn-ghost">Explore Services</a>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="diagnostic-card reveal">
              <span class="card-label">Damage Triage</span>
              <h2>Not sure if your chip or crack can be repaired?</h2>
              <div class="triage-list">
                <div><strong>Chips</strong><span>Stone chips and small impact marks.</span></div>
                <div><strong>Cracks</strong><span>Short cracks that can be stabilized.</span></div>
                <div><strong>Price</strong><span>$77 trade or $110 retail.</span></div>
              </div>
              <a href="<?= \yii\helpers\Url::to(['/site/booking']) ?>" class="mini-link">Start booking</a>
            </div>
          </div>
        </div>
      </div>
      <div class="hero-ticker">
        <span>Windshield Chip Repair</span>
        <span>Windshield Crack Repair</span>
        <span>$77 Trade</span>
        <span>$110 Retail</span>
        <span>Repair Assessment</span>
        <span>Appointment Booking</span>
      </div>
    </section>

    <section class="section-pad service-orbit-section">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-5">
            <div class="section-copy reveal">
              <span class="section-kicker">Why Choose Us</span>
              <h2>Sharper repairs, cleaner finish, safer drive.</h2>
              <p>Instead of offering every glass service, we specialise in chip and crack repairs so customers get focused advice, appointment timing, and aftercare.</p>
              <a href="<?= \yii\helpers\Url::to(['/site/about']) ?>" class="btn btn-brand">Our Approach</a>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="orbit-grid">
              <article class="orbit-card reveal">
                <span>01</span>
                <h3>Precision Resin Repair</h3>
                <p>Stabilizes small chips and improves visible clarity before cracks spread.</p>
              </article>
              <article class="orbit-card reveal featured">
                <span>02</span>
                <h3>Controlled Crack Repair</h3>
                <p>Careful resin work to stabilize repairable windshield cracks.</p>
              </article>
              <article class="orbit-card reveal">
                <span>03</span>
                <h3>Two Pricing Paths</h3>
                <p>Chip repair and crack repair appointments support trade and retail pricing.</p>
              </article>
              <article class="orbit-card reveal dark">
                <span>04</span>
                <h3>Aftercare Guidance</h3>
                <p>Clear curing, cleaning, and safety instructions after every service.</p>
              </article>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="split-showcase">
      <div class="showcase-photo reveal">
        <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/chip-repair-tool.png" alt="Windshield chip repair tool close-up" title="Windshield chip repair service">
      </div>
      <div class="showcase-copy reveal">
        <span class="section-kicker">About C.A.R.</span>
        <h2>Designed like a specialist repair studio, not a basic garage page.</h2>
        <p>We use strong visuals, clear repair routes, and a booking-first experience so customers can quickly understand chip and crack repair options and schedule a visit.</p>
        <div class="showcase-points">
          <span>Glass inspection</span>
          <span>$77 trade / $110 retail</span>
          <span>Time slot booking</span>
        </div>
        <a href="<?= \yii\helpers\Url::to(['/site/about']) ?>" class="btn btn-ghost-dark">Know More</a>
      </div>
    </section>

    <section class="section-pad service-stack-section">
      <div class="container">
        <div class="section-heading text-center reveal">
          <span class="section-kicker">Popular Services</span>
          <h2>Repair paths built around the damage.</h2>
        </div>
        <div class="service-stack">
          <article class="stack-card reveal">
            <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/chip-repair-tool.png" alt="Windshield chip repair tool close-up" title="Windshield chip repair service">
            <div>
              <span>01</span>
              <h3>Chip Assessment</h3>
              <p>Damage size, depth, and location checks before starting the repair.</p>
            </div>
          </article>
          <article class="stack-card reveal">
            <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/crack-repair-service.png" alt="Windshield crack repair in progress" title="Windshield crack repair service">
            <div>
              <span>02</span>
              <h3>Crack Stabilisation</h3>
              <p>Repairable cracks are cleaned, treated, and cured for better stability.</p>
            </div>
          </article>
          <article class="stack-card reveal">
            <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/crack-repair-suction.png" alt="Windshield crack repair with suction tool" title="Windshield crack repair service">
            <div>
              <span>03</span>
              <h3>Repair Finish</h3>
              <p>Final clarity check, cleanup, and aftercare guidance for the repaired glass.</p>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section class="booking-preview">
      <div class="container">
        <div class="booking-preview-card reveal">
          <div>
            <span class="section-kicker">Book Online</span>
            <h2>Reserve your preferred repair time.</h2>
            <p>Select chip repair or crack repair, choose a date, pick a time slot, and send your trade or retail appointment request from the booking page.</p>
          </div>
          <div class="slot-preview">
            <span>09:00</span>
            <span>11:30</span>
            <span>14:00</span>
            <span>16:30</span>
          </div>
          <a href="<?= \yii\helpers\Url::to(['/site/booking']) ?>" class="btn btn-brand">Open Booking</a>
        </div>
      </div>
    </section>

    <section class="section-pad gallery-section">
      <div class="container">
        <div class="section-heading reveal">
          <span class="section-kicker">Recent Work</span>
          <h2>Clean finishes, sharp details, real repair energy.</h2>
        </div>
        <div class="creative-gallery">
          <img class="reveal wide" src="<?= Yii::getAlias('@web') ?>/site-assets/images/hero.png" alt="Technician repairing a windshield chip" title="Windshield chip repair">
          <img class="reveal" src="<?= Yii::getAlias('@web') ?>/site-assets/images/chip-damage-closeup.png" alt="Close-up repairable windshield chip damage" title="Repairable windshield chip damage">
          <img class="reveal tall" src="<?= Yii::getAlias('@web') ?>/site-assets/images/chip-repair-tool.png" alt="Close-up windshield chip repair tool" title="Windshield chip repair tool">
          <img class="reveal" src="<?= Yii::getAlias('@web') ?>/site-assets/images/crack-repair-suction.png" alt="Windshield crack repair with suction tool" title="Windshield crack repair tool">
          <img class="reveal wide" src="<?= Yii::getAlias('@web') ?>/site-assets/images/crack-repair-service.png" alt="Windshield crack repair in progress" title="Windshield crack repair service">
        </div>
      </div>
    </section>
  </main>
