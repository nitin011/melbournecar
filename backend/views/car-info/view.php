<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\CarInfo $model */
$this->title = $model->Make . ' ' . $model->Model;
$this->params['breadcrumbs'][] = ['label' => 'Car Information', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

/**
 * Example: assign image paths to $model->images before rendering
 * $model->images = ['/uploads/cars/1.jpg','/uploads/cars/2.jpg'];
 * or from a related table.
 */
?>

<div class="car-info-view">
    <!-- Header Card -->
    <div class="card card-modern mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h4 class="fw-bold text-accent mb-0">
                        <i class="bi bi-car-front-fill me-2"></i><?= Html::encode($this->title) ?>
                    </h4>
                    <p class="text-muted mb-1">
                        <i class="bi bi-hash"></i> Car ID: <?= Html::encode($model->CID) ?>
                    </p>
                    <span class="badge <?= $model->sold_status ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' ?>">
                        <i class="bi <?= $model->sold_status ? 'bi-check-circle' : 'bi-cart' ?> me-1"></i>
                        <?= $model->sold_status ? 'Sold' : 'Available' ?>
                    </span>
                    <span class="badge <?= $model->car_status ? 'bg-info text-dark' : 'bg-secondary' ?> ms-2">
                        <i class="bi <?= $model->car_status ? 'bi-toggle-on' : 'bi-toggle-off' ?> me-1"></i>
                        <?= $model->car_status ? 'Active' : 'Inactive' ?>
                    </span>
                </div>

                <div class="mt-3 mt-md-0">
                    <?=
                    Html::a(
                            '<i class="bi bi-arrow-left-circle me-1"></i> Back to List',
                            ['index'],
                            ['class' => 'btn btn-gradient me-2']
                    )
                    ?>
                    <?=
                    Html::a(
                            '<i class="bi bi-trash3-fill me-1"></i> Delete',
                            ['delete', 'id' => $model->id],
                            [
                                'class' => 'btn btn-outline-danger',
                                'data' => [
                                    'confirm' => 'Are you sure you want to delete this record?',
                                    'method' => 'post',
                                ],
                            ]
                    )
                    ?>
                </div>
            </div>

            <!-- 🚘 Image Carousel -->
            <?php
// Example: $model->images can be an array of image paths.
// Decode JSON safely — Images column contains a JSON string
$images = [];
if (!empty($model->Images)) {
    $decoded = json_decode($model->Images, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $images = $decoded;
    }
}

// Only show carousel if valid images exist
if (!empty($images)): ?>
    <div id="carCarousel" class="carousel slide mt-4" data-bs-ride="carousel">
        <div class="carousel-inner rounded shadow-sm">
            <?php foreach ($images as $index => $image): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                    <!-- ✅ Wrap each image in GLightbox link -->
                    <a href="<?= Html::encode($image) ?>" class="glightbox" data-gallery="car-gallery">
                        <img src="<?= Html::encode($image) ?>"
                             class="d-block w-100"
                             style="height: 350px; object-fit: cover; cursor: zoom-in;"
                             alt="Car image <?= $index + 1 ?>">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- ✅ Carousel arrows only if multiple images -->
        <?php if (count($images) > 1): ?>
            <button class="carousel-control-prev" type="button"
                    data-bs-target="#carCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button"
                    data-bs-target="#carCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        <?php endif; ?>
    </div>
<?php endif; ?>
        </div>
    </div>

    <!-- 🧾 Quick Specs -->
    <div class="row g-3 mb-4 text-center">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark text-light shadow-sm">
                <i class="bi bi-calendar2-event text-accent fs-4"></i>
                <div class="fw-bold mt-1"><?= Html::encode($model->BuildYr) ?></div>
                <small>Year</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark text-light shadow-sm">
                <i class="bi bi-speedometer2 text-accent fs-4"></i>
                <div class="fw-bold mt-1"><?= Html::encode($model->KM) ?></div>
                <small>Kilometers</small>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark text-light shadow-sm">
                <i class="bi bi-fuel-pump text-accent fs-4"></i>
                <div class="fw-bold mt-1"><?= Html::encode($model->Fuel) ?></div>
                <small>Fuel</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded bg-dark text-light shadow-sm">
                <i class="bi bi-car-front-fill text-accent fs-4"></i>
                <div class="fw-bold mt-1"><?= Html::encode($model->Body) ?></div>
                <small>Body</small>
            </div>
        </div>
    </div>

    <!-- 🧩 Details Sections -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-modern h-100">
                <div class="card-header-modern">
                    <h5><i class="bi bi-info-circle me-2"></i>Vehicle Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless align-middle mb-0 text-light">
                        <tbody>
                            <tr><th>Make</th><td><?= Html::encode($model->Make) ?></td></tr>
                            <tr><th>Model</th><td><?= Html::encode($model->Model) ?></td></tr>
                            <tr><th>Variant</th><td><?= Html::encode($model->Variant) ?></td></tr>
                            <tr><th>Series</th><td><?= Html::encode($model->Series) ?></td></tr>
                            <tr><th>Registration</th><td><?= Html::encode($model->Registration) ?></td></tr>
                            <tr><th>Reg Expiry</th><td><?= Html::encode($model->RegExpiry) ?></td></tr>
                            <tr><th>Seats</th><td><?= Html::encode($model->Seats) ?></td></tr>
                            <tr><th>Doors</th><td><?= Html::encode($model->Doors) ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-modern h-100">
                <div class="card-header-modern">
                    <h5><i class="bi bi-gear-fill me-2"></i>Engine & Build</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless align-middle mb-0 text-light">
                        <tbody>
                            <tr><th>Engine No</th><td><?= Html::encode($model->EngineNo) ?></td></tr>
                            <tr><th>VIN</th><td><?= Html::encode($model->VIN) ?></td></tr>
                            <tr><th>Build Month/Year</th><td><?= Html::encode($model->BuildMth . ' / ' . $model->BuildYr) ?></td></tr>
                            <tr><th>Cylinders</th><td><?= Html::encode($model->Cylinders) ?></td></tr>
                            <tr><th>Litres</th><td><?= Html::encode($model->Litres) ?></td></tr>
                            <tr><th>Drive</th><td><?= Html::encode($model->Drive) ?></td></tr>
                            <tr><th>Fuel</th><td><?= Html::encode($model->Fuel) ?></td></tr>
                            <tr><th>Transmission</th><td><?= Html::encode($model->Transmission) ?></td></tr>
                            <tr><th>Body</th><td><?= Html::encode($model->Body) ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Appearance and Pricing -->
    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5><i class="bi bi-palette me-2"></i>Appearance</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless align-middle text-light">
                        <tbody>
                            <tr><th>Exterior Colour</th><td><?= Html::encode($model->Ext_Colour) ?></td></tr>
                            <tr><th>Interior Colour</th><td><?= Html::encode($model->Int_Colour) ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5><i class="bi bi-cash-coin me-2"></i>Pricing & Sale</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless align-middle text-light">
                        <tbody>
                            <tr><th>Final Price</th><td><?= Html::encode($model->FinalPrice . ' ' . $model->Ccy) ?></td></tr>
                            <tr><th>Sold Status</th><td><?= $model->sold_status ? 'Sold' : 'Available' ?></td></tr>
                            <tr><th>Car Status</th><td><?= $model->car_status ? 'Active' : 'Inactive' ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Condition and Other -->
    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5><i class="bi bi-tools me-2"></i>Condition & History</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless align-middle text-light">
                        <tbody>
                            <tr><th>Condition</th><td><?= Html::encode($model->Conditions) ?></td></tr>
                            <tr><th>Service History</th><td><?= Html::encode($model->ServiceHistory) ?></td></tr>
                            <tr><th>Spare Key</th><td><?= Html::encode($model->SpareKey) ?></td></tr>
                            <tr><th>Traded</th><td><?= Html::encode($model->Traded) ?></td></tr>
                            <tr><th>Reconditioning</th><td><?= Html::encode($model->ReconditioningTxt) ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5><i class="bi bi-calendar2-check me-2"></i>Other Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless align-middle text-light">
                        <tbody>
                            <tr><th>Entry Date</th><td><?= Html::encode($model->EntryDate) ?></td></tr>
                            <tr><th>Car ID</th><td><?= Html::encode($model->CID) ?></td></tr>
                            <tr><th>Status</th><td><?= Html::encode($model->status) ?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Description & Notes -->
    <div class="card card-modern mt-4">
        <div class="card-header-modern">
            <h5><i class="bi bi-card-text me-2"></i>Description & Notes</h5>
        </div>
        <div class="card-body">
            <p class="mb-3"><strong>Description:</strong> <?= nl2br(Html::encode($model->Description)) ?></p>
            <p class="mb-3"><strong>Notes:</strong> <?= nl2br(Html::encode($model->Notes)) ?></p>
           
        </div>
    </div>
</div>
<?php
// Load GLightbox CSS + JS
$this->registerCssFile('https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js', [
    'position' => \yii\web\View::POS_END
]);

// Initialize GLightbox
$script = <<<JS
const lightbox = GLightbox({
  selector: '.glightbox',
  touchNavigation: true,
  loop: true,
  zoomable: true,
  autoplayVideos: false,
  slideEffect: 'fade',
});
JS;

$this->registerJs($script);
?>