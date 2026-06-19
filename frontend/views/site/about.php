<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'About Company | Melbourne Wholesale';
$this->params['bodyPage'] = 'about';
$this->params['seo'] = [
    'description' => 'Learn about Melbourne Wholesale, our vehicle buying experience, featured car inventory, and local support from Port Melbourne.',
    'keywords' => 'about Melbourne Wholesale, Port Melbourne car dealer, used cars Melbourne, vehicle dealership',
    'ogImage' => Yii::getAlias('@web') . '/images/backgrounds/wholesale-cars-page-header.jpg',
];
$this->registerCss('.about-one__progress-shape-1{display:none!important;pointer-events:none!important;}');
?>

<section class="page-header">
    <div class="page-header__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/wholesale-cars-page-header.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>About Company</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= Yii::$app->homeUrl ?>">Home</a></li>
                    <li><span class="icon-arrow-left"></span></li>
                    <li>About Company</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="about-one about-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                <div class="about-one__left">
                    <div class="about-one__img-box">
                        <div class="about-one__img">
                            <img src="<?= Yii::$app->request->baseUrl ?>/images/resources/about-one-img-1.jpg" alt="Melbourne Wholesale vehicle showroom">
                        </div>
                        <div class="about-one__experience-box">
                            <div class="about-one__count-and-text">
                                <div class="about-one__count-shape-1">
                                    <img src="<?= Yii::$app->request->baseUrl ?>/images/shapes/about-one-count-shape-1.png" alt="">
                                </div>
                                <div class="about-one__count count-box">
                                    <h3 class="count-text" data-stop="25" data-speed="1500">25</h3>
                                    <span>+</span>
                                </div>
                                <p class="about-one__count-text">Years Of Experience</p>
                            </div>
                            <div class="about-one__ratting-and-text">
                                <div class="about-one__ratting">
                                    <span class="icon-star"></span>
                                    <span class="icon-star"></span>
                                    <span class="icon-star"></span>
                                    <span class="icon-star"></span>
                                    <span class="icon-star"></span>
                                </div>
                                <p class="about-one__ratting-text">Trustpoint</p>
                            </div>
                            <div class="about-one__rate-box">
                                <p>4.9<span class="icon-star"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms">
                <div class="about-one__right">
                    <div class="section-title-two text-left sec-title-animation animation-style2">
                        <div class="section-title-two__tagline-box">
                            <span class="section-title-two__tagline">ABOUT US</span>
                        </div>
                        <h2 class="section-title-two__title title-animation">Melbourne Wholesale Better Cars, Better Value</h2>
                    </div>
                    <p class="about-one__text">Melbourne Wholesale helps buyers explore quality used and premium vehicles with clear information, responsive support, and a straightforward wholesale experience from our Port Melbourne showroom.</p>
                    <div class="about-one__progress-wrap-inner">
                        <div class="about-one__progress-shape-1 img-bounce">
                            <img src="<?= Yii::$app->request->baseUrl ?>/images/shapes/about-one-progress-shape-1.png" alt="">
                        </div>
                        <div class="about-one__progress-wrap">
                            <div class="about-one__progress-single about-one__progress-single-1">
                                <div class="about-one__progress-box">
                                    <div class="circle-progress" data-options='{ "value": 1.00,"thickness": 10,"emptyFill": "#FFFFFF","lineCap": "square", "size": 120, "fill": { "color": "#FD5B38" } }'></div>
                                    <span>100%</span>
                                </div>
                                <h3 class="about-one__progress-title">Satisfied Clients</h3>
                            </div>
                            <div class="about-one__progress-single">
                                <div class="about-one__progress-box">
                                    <div class="circle-progress" data-options='{ "value": 0.93,"thickness": 10,"emptyFill": "#FFFFFF","lineCap": "square", "size": 120, "fill": { "color": "#FD5B38" } }'></div>
                                    <span>93%</span>
                                </div>
                                <h3 class="about-one__progress-title">Best Prices</h3>
                            </div>
                        </div>
                    </div>
                    <a href="<?= Url::to(['site/car-listing']) ?>" class="thm-btn mt-4">View Inventory</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="top-notch top-notch-two">
    <div class="top-notch__bg-box">
        <div class="top-notch__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/top-notch-bg.jpg);"></div>
    </div>
    <div class="container">
        <div class="top-notch__inner">
            <div class="top-notch__top">
                <div class="top-notch__top-left">
                    <h5 class="top-notch__top-sub-title">Melbourne Vehicle Wholesalers</h5>
                    <h3 class="top-notch__top-title">Connected Wholesale <br>Vehicle Supply</h3>
                </div>
                <div class="top-notch__top-btn-box">
                    <a href="<?= Url::to(['site/contact']) ?>" class="top-notch__top-btn thm-btn">CONTACT US</a>
                </div>
            </div>
            <div class="top-notch__bottom">
                <div class="top-notch__img-box">
                    <div class="top-notch__img wow zoomIn animated animated" data-wow-delay="500ms" data-wow-duration="2500ms">
                        <img src="<?= Yii::$app->request->baseUrl ?>/images/resources/top-notch-img-1.png" alt="Premium vehicle" class="float-bob-y">
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6 wow fadeInLeft" data-wow-delay="100ms">
                        <div class="top-notch__single">
                            <div class="top-notch__icon">
                                <span class="icon-dubble-arrow"></span>
                            </div>
                            <h3 class="top-notch__title"><a href="<?= Url::to(['site/car-listing']) ?>">Wholesale vehicle <br>listings</a></h3>
                            <p class="top-notch__text">Browse our stock with clear vehicle information.</p>
                            <div class="top-notch__btn-box">
                                <a href="<?= Url::to(['site/car-listing']) ?>" class="top-notch__btn thm-btn">Go to Listings</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms">
                        <div class="top-notch__single top-notch__single-2">
                            <div class="top-notch__icon">
                                <span class="icon-tag"></span>
                            </div>
                            <h3 class="top-notch__title"><a href="<?= Url::to(['site/contact']) ?>">Tell us what <br>you need</a></h3>
                            <p class="top-notch__text">Ask our team about vehicles matching your brief.</p>
                            <div class="top-notch__btn-box">
                                <a href="<?= Url::to(['site/contact']) ?>" class="top-notch__btn thm-btn">Enquire Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="faq-one about-faq">
    <div class="faq-one__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/wholesale-cars-page-header.jpg);"></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="faq-one__left">
                    <div class="section-title-three text-left sec-title-animation animation-style1">
                        <div class="section-title-three__tagline-box">
                            <span class="section-title-three__tagline">Frequently Asked Questions</span>
                        </div>
                        <h2 class="section-title-three__title title-animation">Questions & Answers</h2>
                    </div>
                    <p class="faq-one__text">A few quick answers about how Melbourne Wholesale helps customers browse, enquire, inspect, and move forward with confidence.</p>
                    <div class="accrodion-grp faq-one-accrodion" data-grp-name="faq-one-accrodion-1">
                        <?php foreach ([
                            ['What services does your business provide?', 'We connect wholesalers and dealerships with quality vehicle opportunities backed by responsive support and clear vehicle information.'],
                            ['How do I inspect a listed vehicle?', 'Request login access to connect and view available vehicle listings and inspection details.'],
                            ['Do I need an account to view cars?', 'Yes you need to contact us to gain your exclusive access to car listings.'],
                            ['How do I get started?', 'Browse the inventory, open a vehicle detail page, and contact our team for next steps.'],
                        ] as $index => $faq): ?>
                            <div class="accrodion<?= $index === 1 ? ' active' : '' ?>">
                                <div class="accrodion-title">
                                    <h4><?= Html::encode($faq[0]) ?></h4>
                                </div>
                                <div class="accrodion-content">
                                    <div class="inner">
                                        <p><?= Html::encode($faq[1]) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="faq-one__right">
                    <div class="faq-one__happy-client">
                        <div class="faq-one__happy-client-bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/faq-one-happy-client-bg.jpg);"></div>
                        <div class="faq-one__happy-client-icon">
                            <span class="icon-rating"></span>
                        </div>
                        <h3 class="faq-one__happy-client-title">Wholesale Vehicle Access Made Simple</h3>
                        <p class="about-faq__support-text">We help wholesalers and dealers source quality vehicles with clear communication, fast turnaround, and straightforward support throughout the process.</p>
                        <div class="about-faq__stats">
                            <div>
                                <span>4.8</span>
                                <p>Dealer Rating</p>
                            </div>
                            <div>
                                <span>106+</span>
                                <p>Wholesale Listings</p>
                            </div>
                        </div>
                        <ul class="faq-one__happy-client-points list-unstyled">
                            <li><div class="icon"><span class="icon-dabble-arrow-left"></span></div><p>Responsive dealer support</p></li>
                            <li><div class="icon"><span class="icon-dabble-arrow-left"></span></div><p>Clear vehicle information</p></li>
                            <li><div class="icon"><span class="icon-dabble-arrow-left"></span></div><p>Efficient enquiry handling</p></li>
                        </ul>
                        <a href="<?= Url::to(['site/contact']) ?>" class="thm-btn about-faq__btn">Talk to Our Team</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
