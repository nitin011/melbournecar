<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\CarInfo[] $featuredCars */
/** @var array[] $makeStats */
/** @var int $totalActiveCars */

$this->title = 'Melbourne Wholesale | Featured Car Inventory';
$this->params['bodyPage'] = 'home';
$this->params['seo'] = [
    'description' => 'Explore Melbourne Wholesale featured car inventory, pre-owned vehicles, luxury cars, and local vehicle sales support in Port Melbourne.',
    'keywords' => 'Melbourne Wholesale, featured cars, used cars Melbourne, luxury cars, car listings Port Melbourne',
    'ogImage' => Yii::getAlias('@web') . '/images/backgrounds/slider-2-1.jpg',
];
$this->registerCss('.about-one__progress-shape-1{display:none!important;pointer-events:none!important;}');

$fallbackCars = [
    ['title' => '2024 Toyota Innova Crysta', 'description' => 'Economy family vehicle', 'image' => Yii::$app->request->baseUrl . '/images/check-out/check-out-2-1.jpg', 'url' => Url::to(['site/car-listing']), 'sold' => false, 'km' => '42,000', 'transmission' => 'Automatic', 'fuel' => 'Petrol', 'date' => '03/2024', 'drive' => 'FWD', 'body' => 'Wagon', 'seats' => '7', 'registration' => 'Demo'],
    ['title' => '2023 Tesla S-Line', 'description' => 'Electric premium sedan', 'image' => Yii::$app->request->baseUrl . '/images/check-out/check-out-2-2.jpg', 'url' => Url::to(['site/car-listing']), 'sold' => false, 'km' => '18,500', 'transmission' => 'Automatic', 'fuel' => 'Electric', 'date' => '08/2023', 'drive' => 'AWD', 'body' => 'Sedan', 'seats' => '5', 'registration' => 'Demo'],
    ['title' => '2022 BMW 640 XI Gran', 'description' => 'Luxury grand tourer', 'image' => Yii::$app->request->baseUrl . '/images/check-out/check-out-2-3.jpg', 'url' => Url::to(['site/car-listing']), 'sold' => false, 'km' => '36,800', 'transmission' => 'Automatic', 'fuel' => 'Petrol', 'date' => '11/2022', 'drive' => 'AWD', 'body' => 'Coupe', 'seats' => '4', 'registration' => 'Demo'],
    ['title' => '2021 Maserati Ghibli SQ4', 'description' => 'Premium performance sedan', 'image' => Yii::$app->request->baseUrl . '/images/check-out/check-out-2-4.jpg', 'url' => Url::to(['site/car-listing']), 'sold' => false, 'km' => '29,200', 'transmission' => 'Automatic', 'fuel' => 'Petrol', 'date' => '06/2021', 'drive' => 'AWD', 'body' => 'Sedan', 'seats' => '5', 'registration' => 'Demo'],
    ['title' => '2020 Audi A4 1.8 TFSI', 'description' => 'Comfortable executive sedan', 'image' => Yii::$app->request->baseUrl . '/images/check-out/check-out-2-5.jpg', 'url' => Url::to(['site/car-listing']), 'sold' => false, 'km' => '58,400', 'transmission' => 'Automatic', 'fuel' => 'Petrol', 'date' => '02/2020', 'drive' => 'FWD', 'body' => 'Sedan', 'seats' => '5', 'registration' => 'Demo'],
    ['title' => '2022 BMW Sports Car', 'description' => 'Performance coupe', 'image' => Yii::$app->request->baseUrl . '/images/check-out/check-out-2-6.jpg', 'url' => Url::to(['site/car-listing']), 'sold' => false, 'km' => '24,900', 'transmission' => 'Automatic', 'fuel' => 'Petrol', 'date' => '09/2022', 'drive' => 'RWD', 'body' => 'Coupe', 'seats' => '4', 'registration' => 'Demo'],
];

$decodeImage = static function ($car): string {
    if (!empty($car->Images)) {
        $images = json_decode($car->Images, true);
        if (is_array($images) && !empty($images[0])) {
            return $images[0];
        }
    }

    return Yii::$app->request->baseUrl . '/images/logo/product-img-bn.png';
};

$formatCar = static function ($car) use ($decodeImage): array {
    $titleParts = array_filter([$car->CompYr ?: $car->BuildYr, $car->Make, $car->Model, $car->Variant]);

    return [
        'title' => $titleParts ? implode(' ', $titleParts) : 'Featured Vehicle',
        'description' => $car->Description ?: 'Featured Melbourne Wholesale vehicle',
        'image' => $decodeImage($car),
        'url' => !empty($car->VIN) ? Url::to(['site/car-details', 'vin' => $car->VIN]) : Url::to(['site/car-listing']),
        'sold' => (int) $car->sold_status === 1,
        'km' => $car->KM ?: '-',
        'transmission' => $car->Transmission ?: '-',
        'fuel' => $car->Fuel ?: '-',
        'date' => ($car->CompMth ?: '-') . '/' . ($car->CompYr ?: '-'),
        'drive' => $car->Drive ?: '-',
        'body' => $car->Body ?: '-',
        'seats' => $car->Seats ?: '-',
        'registration' => $car->Registration ?: '-',
    ];
};

$cars = !empty($featuredCars)
    ? array_map($formatCar, $featuredCars)
    : $fallbackCars;

$fallbackMakeStats = [
    ['Make' => 'Toyota', 'car_count' => 12],
    ['Make' => 'BMW', 'car_count' => 9],
    ['Make' => 'Mercedes-Benz', 'car_count' => 7],
    ['Make' => 'Audi', 'car_count' => 6],
    ['Make' => 'Porsche', 'car_count' => 5],
    ['Make' => 'Ford', 'car_count' => 4],
];
$makeStats = !empty($makeStats) ? $makeStats : $fallbackMakeStats;
$makeCounts = [];
foreach ($makeStats as $make) {
    $makeCounts[] = (int) ($make['car_count'] ?? 0);
}
$totalActiveCars = !empty($totalActiveCars) ? (int) $totalActiveCars : array_sum($makeCounts);
$maxMakeCount = max(array_merge([1], $makeCounts));
?>

<section class="main-slider-two">
    <div class="main-slider-two__carousel owl-carousel owl-theme">
        <?php foreach ([1, 2, 3] as $slide): ?>
            <div class="item">
                <div class="main-slider-two__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/slider-2-1.jpg);"></div>
                <div class="main-slider-two__shape-1"></div>
                <div class="main-slider-two__img">
                    <img src="<?= Yii::$app->request->baseUrl ?>/images/resources/main-slider-two-img-1.png" alt="Featured Melbourne Wholesale vehicle" class="float-bob-y">
                </div>
                <div class="container">
                    <div class="main-slider-two__content">
                        <div class="main-slider-two__sub-title-box">
                            <p class="main-slider-two__sub-title">Direct Access to Wholesale Vehicles</p>
                        </div>
                        <h2 class="main-slider-two__title">Trusted Melbourne <br> Vehicle Wholesalers</h2>
                        <div class="main-slider-two__btn-box">
                            <a href="<?= Url::to(['site/car-listing']) ?>" class="thm-btn main-slider-two__btn">Go to Listings</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="about-one">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow slideInLeft" data-wow-delay="100ms" data-wow-duration="2500ms">
                <div class="about-one__left">
                    <div class="about-one__img-box">
                        <div class="about-one__img">
                            <img src="<?= Yii::$app->request->baseUrl ?>/images/resources/about-one-img-1.jpg" alt="Melbourne Wholesale showroom vehicle">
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
                                    <span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span>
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
                        
                        <h2 class="section-title-two__title title-animation">Melbourne Wholesale Better Cars, Better Value</h2>
                    </div>
                    <p class="about-one__text">Melbourne Wholesale helps customers explore reliable pre-owned and premium vehicles with clear information, responsive support, and a local team in Port Melbourne.</p>
                    <div class="about-one__progress-wrap-inner">
                        <div class="about-one__progress-shape-1 img-bounce">
                            <img src="<?= Yii::$app->request->baseUrl ?>/images/shapes/about-one-progress-shape-1.png" alt="">
                        </div>
                        <div class="about-one__progress-wrap">
                            <div class="about-one__progress-single about-one__progress-single-1">
                                <div class="about-one__progress-box">
                                    <div class="circle-progress" data-options='{ "value": 1.0,"thickness": 10,"emptyFill": "#FFFFFF","lineCap": "square", "size": 120, "fill": { "color": "#f50202" } }'></div>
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
                    <a href="<?= Url::to(['site/about']) ?>" class="thm-btn mt-4">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="like-us-two">
    <div class="like-us-two__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/shapes/like-us-two-bg-shape.png);"></div>
    <div class="container">
        <div class="row">
            <?php foreach ([
                ['Wholesale Vehicles', 'Carefully selected inventory across practical, premium, and luxury vehicle categories.', 'site/car-listing'],
                ['Fast Trade Response', 'A responsive local team to help with enquiries, inspections, and next steps.', 'site/contact'],
                ['Buyer-Focused Service', 'Clear paths for browsing current stock and speaking with the team about your needs.', 'site/contact'],
            ] as $index => $item): ?>
                <div class="col-xl-4 col-lg-4 wow <?= $index === 1 ? 'fadeInUp' : ($index === 0 ? 'fadeInLeft' : 'fadeInRight') ?>" data-wow-delay="<?= 100 + ($index * 200) ?>ms">
                    <div class="like-us-two__single">
                        <div class="like-us-two__single-shape"></div>
                        <div class="like-us-two__content">
                            <h3 class="like-us-two__title"><a href="<?= Url::to([$item[2]]) ?>"><?= Html::encode($item[0]) ?></a></h3>
                            <p class="like-us-two__text"><?= Html::encode($item[1]) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="check-out-three" id="featuredCarInventory">
    <div class="container">
        <div class="section-title-three text-center sec-title-animation animation-style1">
            <div class="section-title-three__tagline-box">
                <span class="section-title-three__tagline">Check out Our Recent Cars</span>
            </div>
            <h2 class="section-title-three__title title-animation text-black">Featured Car Inventory</h2>
        </div>
        <div class="row">
            <?php foreach (array_slice($cars, 0, 6) as $index => $car): ?>
                <div class="col-xl-4 col-lg-6 col-md-6 wow <?= $index % 3 === 1 ? 'fadeInUp' : ($index % 3 === 0 ? 'fadeInLeft' : 'fadeInRight') ?> mt-6" data-wow-delay="<?= 100 + ($index * 100) ?>ms">
                    <div class="check-out-three__single">
                        <div class="check-out-three__img-box">
                            <div class="check-out-three__img">
                                <?php if (!empty($car['sold'])): ?>
                                    <div class="sold-ribbon">
                                        <span>SOLD</span>
                                    </div>
                                <?php endif; ?>
                                <a href="<?= Html::encode($car['url']) ?>">
                                    <img src="<?= Html::encode($car['image']) ?>" alt="<?= Html::encode($car['title']) ?>">
                                </a>
                            </div>
                        </div>

                        <div class="check-out-three__content">
                            <div class="check-out-three__header">
                                <h3 class="check-out-three__title">
                                    <a href="<?= Html::encode($car['url']) ?>"><?= Html::encode($car['title']) ?></a>
                                </h3>
                                <p class="text-white small mb-0"><?= Html::encode($car['description']) ?></p>
                            </div>

                            <div class="car-card__details mt-2">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-speedometer2 text-danger me-2"></i><span><?= Html::encode($car['km']) ?> km</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-gear-wide-connected text-danger me-2"></i><span><?= Html::encode($car['transmission']) ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-fuel-pump text-danger me-2"></i><span><?= Html::encode($car['fuel']) ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-calendar3 text-danger me-2"></i><span><?= Html::encode($car['date']) ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-gear-fill text-danger me-2"></i><span><?= Html::encode($car['drive']) ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-car-front text-danger me-2"></i><span><?= Html::encode($car['body']) ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-people text-danger me-2"></i><span><?= Html::encode($car['seats']) ?> Seats</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-cpu-fill text-danger me-2"></i><span><?= Html::encode($car['registration']) ?></span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="check-out-three__view">
                                <a href="<?= Html::encode($car['url']) ?>">
                                    View Details <span class="icon-arrow-right"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="top-notch">
    <div class="top-notch__bg-box">
        <div class="top-notch__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/top-notch-bg.jpg);"></div>
    </div>
    <div class="container">
        <div class="top-notch__inner">
            <div class="top-notch__top">
                <div class="top-notch__top-left">
                    <h5 class="top-notch__top-sub-title">Melbourne Vehicle Wholesalers</h5>
                    <h3 class="top-notch__top-title">Connected Wholesale<br> Vehicle Supply</h3>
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
                            <div class="top-notch__icon"><span class="icon-dubble-arrow"></span></div>
                            <h3 class="top-notch__title"><a href="<?= Url::to(['site/car-listing']) ?>">Wholesale vehicle <br>listings</a></h3>
                            <p class="top-notch__text">Browse our stock with clear vehicle information.</p>
                            <div class="top-notch__btn-box"><a href="<?= Url::to(['site/car-listing']) ?>" class="top-notch__btn thm-btn">Go to Listings</a></div>
                        </div>
                    </div>
                    <div class="col-xl-6 wow fadeInRight" data-wow-delay="100ms">
                        <div class="top-notch__single top-notch__single-2">
                            <div class="top-notch__icon"><span class="icon-tag"></span></div>
                            <h3 class="top-notch__title"><a href="<?= Url::to(['site/car-listing']) ?>">Tell us what <br>you need</a></h3>
                            <p class="top-notch__text">Ask our team about vehicles matching your brief.</p>
                            <div class="top-notch__btn-box"><a href="<?= Url::to(['site/contact']) ?>" class="top-notch__btn thm-btn">Enquire Now</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="make-showcase make-showcase--atlas">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-4 col-lg-5 wow fadeInLeft" data-wow-delay="100ms">
                <div class="make-showcase__intro">
                    <div class="make-showcase__eyebrow">Inventory by make</div>
                    <h2 class="make-showcase__title">Explore stock by the brands people ask for most</h2>
                    <p class="make-showcase__text">A quick visual snapshot of the makes currently available, led by the brands with the strongest stock depth.</p>
                    <div class="make-showcase__total">
                        <span><?= Html::encode((string) $totalActiveCars) ?></span>
                        <p>Vehicles Available</p>
                    </div>
                    <a href="<?= Url::to(['site/car-listing']) ?>" class="thm-btn make-showcase__btn">View All Cars</a>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7">
                <div class="make-showcase__grid">
                    <?php foreach (array_slice($makeStats, 0, 12) as $index => $make): ?>
                        <?php
                        $makeName = trim((string) ($make['Make'] ?? 'Other'));
                        $carCount = (int) ($make['car_count'] ?? 0);
                        $percentage = min(100, max(8, (int) round(($carCount / $maxMakeCount) * 100)));
                        $initial = strtoupper(substr($makeName, 0, 1));
                        $makeUrl = Url::to(['site/car-listing', 'CarInfoSearch' => ['Make' => $makeName]]);
                        ?>
                        <a class="make-showcase__card <?= $index === 0 ? 'make-showcase__card--hero' : '' ?> wow fadeInUp" data-wow-delay="<?= 80 + ($index * 45) ?>ms" href="<?= Html::encode($makeUrl) ?>">
                            <span class="make-showcase__mark"><?= Html::encode($initial) ?></span>
                            <span class="make-showcase__meta">
                                <strong><?= Html::encode($makeName) ?></strong>
                                <em><?= Html::encode((string) $carCount) ?> <?= $carCount === 1 ? 'car' : 'cars' ?> available</em>
                            </span>
                            <?php if ($index === 0): ?>
                                <span class="make-showcase__label">Most available</span>
                            <?php endif; ?>
                            <span class="make-showcase__meter" aria-hidden="true">
                                <span style="width: <?= Html::encode((string) $percentage) ?>%;"></span>
                            </span>
                            <span class="make-showcase__arrow icon-arrow-right"></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
