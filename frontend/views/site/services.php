<?php
$this->title = 'Services | C.A.R. Autoglass Repairs';
$this->params['bodyPage'] = 'services';
$this->params['seo'] = [
    'description' => 'View chip repair and crack repair services from C.A.R. Autoglass Repairs. Focused windshield repairs, clear process, and $77 trade or $110 retail pricing.',
    'keywords' => 'windshield chip repair service, windshield crack repair service, auto glass repair pricing, windshield repair booking service',
    'ogImage' => Yii::getAlias('@web') . '/site-assets/images/crack-repair-service.png',
];
?>
<main>
    <section class="inner-hero creative-inner">
      <div class="hero-image">
        <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/crack-repair-service.png" alt="Windshield crack repair service for repairable cracks" title="Windshield crack repair service">
      </div>
      <div class="hero-geometry"></div>
      <div class="container">
        <span class="section-kicker reveal">Service Studio</span>
        <h1 class="inner-title reveal">Focused windshield chip and crack repair.</h1>
        <p class="inner-text reveal">For now, C.A.R. Autoglass Repairs specialises in repairable windshield chips and cracks with $77 trade and $110 retail pricing.</p>
      </div>
    </section>

    <section class="section-pad service-menu-lab">
      <div class="container">
        <div class="section-heading text-center reveal">
          <span class="section-kicker">Repair Menu</span>
          <h2>Two repair services, two unbeatable prices.</h2>
        </div>
        <div class="service-menu-grid">
          <article class="service-card reveal"><span class="line-icon">01</span><h3>Windshield Chip Repair</h3><p>Resin repair for stone chips and small impact marks before damage spreads.</p><strong class="price-tag">$77 <span>(Trade)</span> / $110 <span>(Retail)</span></strong><a href="<?= \yii\helpers\Url::to(['/site/booking']) ?>">Book this service</a></article>
          <article class="service-card reveal premium"><span class="line-icon">02</span><h3>Windshield Crack Repair</h3><p>Repair support for short, repairable windshield cracks that need stabilisation.</p><strong class="price-tag">$77 <span>(Trade)</span> / $110 <span>(Retail)</span></strong><a href="<?= \yii\helpers\Url::to(['/site/booking']) ?>">Book this service</a></article>
        </div>
      </div>
    </section>

    <section class="service-feature-row">
      <div class="service-feature-image reveal">
        <img src="<?= Yii::getAlias('@web') ?>/site-assets/images/chip-repair-tool.png" alt="Close-up windshield chip repair service" title="Windshield chip repair service">
      </div>
      <div class="service-feature-copy reveal">
        <span class="section-kicker">Repair Logic</span>
        <h2>Repairable chips and cracks are our specialty.</h2>
        <p>Fast chip and crack repairs, booked online.</p>
        <p> C.A.R Auto Glass Repairs specialise in windscreen chip and crack repairs. Customers can choose the repair type, enter their vehicle details, pick a preferred date and time, and book directly through the website.</p>
        <a href="<?= \yii\helpers\Url::to(['/site/booking']) ?>" class="btn btn-brand">Book Service</a> 
      </div>
    </section>

    <section class="section-pad comparison-section">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-5">
            <div class="section-copy reveal">
              <span class="section-kicker">Immediate Booking</span>
              <h2>What to Repair right now?</h2>
              <p>Customers can quickly scan what C.A.R. currently handles before booking a trade or retail repair slot.</p>
            </div>
          </div>
          <div class="col-lg-7">
            <div class="comparison-grid reveal">
              <div><strong>Chip Repair</strong><span>Stone chips, small impact marks, and minor windshield damage.</span></div>
              <div><strong>Crack Repair</strong><span>Short, repairable cracks that can be stabilized with resin.</span></div>
              <div><strong>Pricing</strong><span>Chip and crack repair appointments are $77 trade or $110 retail.</span></div>
              
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
