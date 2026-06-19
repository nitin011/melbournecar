<?php
/** @var yii\web\View $this */
/** @var backend\models\CarInfo $model */
/** @var frontend\models\Enquiry $carModel */
/** @var backend\models\CarInfo|null $previous */

/** @var backend\models\CarInfo|null $next */
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5\ActiveForm;

$this->title = Html::encode(\frontend\controllers\SiteController::trim_words($model->Description ?: $model->Make . ' ' . $model->Model, 4) . ' | Melbourne Wholesale');

$images = json_decode($model->Images, true);
if (!is_array($images))
    $images = [];
$mainImage = $images[0] ?? 'https://melbournewholesale.au/images/logo/product-img-bn.png';
$carModel->car_id = $model->id;
$page = Yii::$app->request->get('page', 1);
$perPage = Yii::$app->request->get('per-page', 20);
?>

<?php
$this->registerCss("


.car-hero img {
  width: auto;
  max-width: 100%;
  /*object-fit: fill; */
  border-radius: 12px;
}
.section-compact { padding: 40px 0; }
.card-compact { border: 0; border-radius: 14px; box-shadow: 0 6px 20px rgba(0,0,0,.06); margin-bottom: 25px; }
.card-compact .card-body { padding: 22px 26px; }
h3.h-title { font-weight: 700; margin-bottom: 6px; letter-spacing: .2px; }
.text-dim { color: #7c8794; }

/* Chips */
.car-chips { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 14px; }
.car-chips li { display: flex; align-items: center; gap: 8px; background: #f8f9fa; padding: 8px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; color: #333; }
.car-chips i { color: #f50202; font-size: 15px; }

/* Carousel */

@media (max-width: 767px) { .car-hero img { height: 300px !important;} }

/* Spec Grid */
.spec-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 14px; }
.spec-item { display: flex; align-items: center; gap: 10px; background: #f9fafb; padding: 12px 15px; border-radius: 10px; transition: all 0.3s ease; }
.spec-item:hover { background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transform: translateY(-2px); }
.spec-item i { color: #f50202; font-size: 18px; width: 22px; text-align: center; }
.spec-label { font-weight: 600; color: #222; font-size: 13px; flex: 1; }
.spec-value { font-size: 13px; color: #555; text-align: right; }

/* Card Titles */
.section-title { font-weight: 700; color: #111; margin-bottom: 18px; font-size: 18px; display: flex; align-items: center; justify-content: space-between; }

/* Download Button */
.download-btn { background: #f50202; color: #fff; border: none; padding: 8px 18px; border-radius: 50px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; transition: all .3s ease; }
.download-btn:hover { background: #c40000; transform: translateY(-2px); text-decoration: none; color: #fff; box-shadow: 0 4px 12px rgba(245, 2, 2, 0.4); }

/* Navigation */
.car-navigation-bar { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; background: linear-gradient(90deg, #111, #333); border-radius: 14px; padding: 12px 18px; margin: 30px auto 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.25); gap: 16px; position: sticky; top: 70px; transition: all 0.3s ease; }
.car-navigation-bar .nav-btn { display: flex; align-items: center; gap: 10px; background: #f50202; color: #fff; font-weight: 600; border-radius: 8px; padding: 10px 18px; text-decoration: none; font-size: 14px; position: relative; box-shadow: 0 4px 12px rgba(245, 2, 2, 0.3); transition: all 0.3s ease; }
.car-navigation-bar .nav-btn:hover { background: #fff; color: #f50202; transform: translateY(-3px); box-shadow: 0 6px 20px rgba(245, 2, 2, 0.5); }
.car-navigation-bar .nav-divider { width: 2px; height: 26px; background: rgba(255,255,255,0.2); }
@media (max-width: 768px) { .car-navigation-bar { flex-direction: column; gap: 12px; padding: 16px; } .car-navigation-bar .nav-btn { width: 100%; justify-content: center; font-size: 13px; } .car-navigation-bar .nav-divider { display: none; } }

/* Full width special sections */
.full-width-section { grid-column: 1 / -1; background: #fff; padding: 18px 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
.full-width-section i { color: #f50202; margin-right: 6px; }
");
?>

<!-- 🔝 NAVIGATION BAR -->
<div class="container">
    <div class="car-navigation-bar">
        <a href="<?=
        Url::to([
            'site/car-listing',
            'page' => $page,
            'per-page' => $perPage
        ])
        ?>" class="nav-btn"><i class="bi bi-arrow-left-circle"></i> Back to List</a>
        <div class="nav-divider"></div>
        <?php if ($next): ?>
            <a href="<?=
            Url::to([
                'site/car-details',
                'vin' => $next->VIN,
                'page' => $page,
                'per-page' => $perPage
            ])
            ?>" class="nav-btn">
                <i class="bi bi-chevron-double-left"></i> 
                <?= Html::encode($next->Make . ' ' . $next->Model) ?>
            </a>
        <?php endif; ?>

        <?php if ($previous): ?>
            <a href="<?=
            Url::to([
                'site/car-details',
                'vin' => $previous->VIN,
                'page' => $page,
                'per-page' => $perPage
            ])
            ?>" class="nav-btn">
                   <?= Html::encode($previous->Make . ' ' . $previous->Model) ?> 
                <i class="bi bi-chevron-double-right"></i>
            </a>
        <?php endif; ?>

    </div>
</div>

<!-- 🏎️ MAIN CONTENT -->
<section class="listing-single section-compact">
    <div class="container">

        <!-- Carousel -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-5">
                <div class="text-center mb-4">
                    <h3 class="h-title"><?= Html::encode($model->CompYr . ' ' . $model->Make . ' ' . $model->Model) ?></h3>
                    <ul class="car-chips">
                        <li><i class="bi bi-calendar"></i> <?= Html::encode($model->CompYr) ?></li>
                        <li><i class="bi bi-speedometer2"></i> <?= Html::encode($model->KM) ?> km</li>
                        <li><i class="bi bi-gear"></i> <?= Html::encode($model->Transmission) ?></li>
                        <li><i class="bi bi-fuel-pump"></i> <?= Html::encode($model->Fuel) ?></li>
                    </ul>
                </div>
                <?php if (!empty($model->Description)): ?>
                    <div class="full-width-section"><i class="bi bi-info-circle"></i> <strong>Description:</strong> <?= Html::encode($model->Description) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-lg-7">
                <div id="carCarousel" class="carousel slide car-hero card-compact" data-bs-ride="carousel">
                    <?php if ((int) $model->sold_status === 1): ?>
                        <div class="sold-ribbon sold-ribbon--carousel">
                            <span>SOLD</span>
                        </div>
                    <?php endif; ?>
                    <div class="carousel-inner">
                        <?php foreach ($images as $i => $pic): ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <a href="<?= Html::encode($pic) ?>" class="glightbox" data-gallery="car-gallery">
                                    <img src="<?= Html::encode($pic) ?>" class="d-block w-100" alt="Car Image <?= $i + 1 ?>">
                                </a>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($images)): ?>
                            <div class="carousel-item active">
                                <img src="<?= Html::encode($mainImage) ?>" alt="Default Image" class="d-block w-100">
                            </div>
                        <?php endif; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" style="filter: invert(1);"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" style="filter: invert(1);"></span>
                    </button>
                </div>
            </div>

        </div>

        <!-- Specifications -->
        <div class="card card-compact">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="section-title"><i class="bi bi-card-list text-danger me-2"></i> Vehicle Specifications</h5>

                    <a href="<?= Url::to(['site/download-car-pdf', 'vin' => $model->VIN]) ?>" class="download-btn">
                        <i class="bi bi-file-earmark-arrow-down"></i> Download
                    </a>
                </div>

                <div class="spec-grid">
                    <?php
                    $specs = [
                        'Body Type' => [$model->Body, 'bi-car-front'],
                        'Build Month' => [$model->BuildMth, 'bi-calendar3'],
                        'Build Year' => [$model->BuildYr, 'bi-calendar2'],
                        'Compliance Month' => [$model->CompMth, 'bi-calendar4'],
                        'Compliance Year' => [$model->CompYr, 'bi-calendar4-event'],
                        'Condition' => [$model->Conditions, 'bi-award'],
                        'Cylinders' => [$model->Cylinders, 'bi-disc'],
                        'Doors' => [$model->Doors, 'bi-door-closed'],
                        'Drive' => [$model->Drive, 'bi-compass'],
                        'Engine No' => [$model->EngineNo, 'bi-gear-fill'],
                        'Entry Date' => [date('d M, Y', strtotime($model->EntryDate)), 'bi-calendar-check'],
                        'Exterior Color' => [$model->Ext_Colour, 'bi-palette'],
                        //'Final Price' => [$model->FinalPrice, 'bi-currency-dollar'],
                        'Fuel' => [$model->Fuel, 'bi-fuel-pump'],
                        'Int. Color' => [$model->Int_Colour, 'bi-palette2'],
                        'KM' => [$model->KM, 'bi-speedometer'],
                        'Litres' => [$model->Litres, 'bi-droplet'],
                        'Make' => [$model->Make, 'bi-building'],
                        'Model' => [$model->Model, 'bi-tags'],
                        'MY' => [$model->MY, 'bi-calendar3-event'],
                        'Reconditioning' => [$model->Reconditioning, 'bi-wrench'],
                        'Reconditioning Txt' => [$model->ReconditioningTxt, 'bi-tools'],
                        'Reg Expiry' => [date('d M, Y', strtotime($model->RegExpiry)), 'bi-calendar-x'],
                        'Registration' => [$model->Registration, 'bi-card-text'],
                        'Seats' => [$model->Seats, 'bi-person-lines-fill'],
                        'Series' => [$model->Series, 'bi-layers'],
                        'Service History' => [app\models\CarEval::name($model->ServiceHistory), 'bi-book-half'],
                        'Spare Key' => [$model->SpareKey, 'bi-key'],
                        'Traded' => [$model->Traded, 'bi-arrow-left-right'],
                        'Transmission' => [$model->Transmission, 'bi-shuffle'],
                        'Variant' => [$model->Variant, 'bi-diagram-3'],
                        'VIN' => [$model->VIN, 'bi-hash'],
                    ];

                    foreach ($specs as $label => [$value, $icon]):
                        if (!empty($value)):
                            ?>
                            <div class="spec-item"><i class="bi <?= $icon ?>"></i><div class="spec-label"><?= Html::encode($label) ?></div><div class="spec-value"><?= Html::encode($value) ?></div></div>
                            <?php
                        endif;
                    endforeach;
                    ?>

                    <?php if (!empty($model->Notes)): ?>
                        <div class="full-width-section"><i class="bi bi-info-circle"></i> <strong>Notes:</strong>  <?= nl2br(Html::encode($model->Notes)) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($model->Description)): ?>
                        <div class="full-width-section"><i class="bi bi-info-circle"></i> <strong>Description:</strong>  <?= nl2br(Html::encode($model->Description)) ?></div>
                    <?php endif; ?>



                </div>
            </div>
        </div>

    </div>
</section>

<!-- ✅ GLightbox -->
<?php
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css');
$this->registerCssFile('https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js', ['position' => \yii\web\View::POS_END]);
$this->registerJs("GLightbox({ selector: '.glightbox', touchNavigation: true, loop: true, zoomable: true });");
?>
