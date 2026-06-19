<?php

use yii\helpers\Url;
use yii\helpers\Html;
use yii\widgets\LinkPager;
use yii\bootstrap5\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Car Listings || Melbourne Wholesale || Car Dealership';
$page = Yii::$app->request->get('page', 1);
$perPage = Yii::$app->request->get('per-page', 20);
?>

<!-- PAGE HEADER -->
<section class="page-header">
    <div class="page-header__bg"
         style="background-image:url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/wholesale-cars-page-header.jpg);"></div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Car Listings</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= Url::to(['site/index']) ?>">Home</a></li>
                    <li><span class="icon-arrow-left"></span></li>
                    <li>Car Listings</li>
                </ul>
            </div>
        </div>
    </div>
</section>



<!-- FILTER SECTION -->
<section class="filter-section py-4">
    <div class="container">
        <div class="filter-card shadow-sm p-4 rounded-4">

            <!-- MOBILE TOGGLE -->
            <button class="btn btn-danger d-lg-none mb-3 w-100 rounded-pill py-2 fw-semibold"
                    type="button" data-bs-toggle="collapse" data-bs-target="#carFilters">
                <i class="bi bi-sliders"></i> Filter Cars
            </button>

            <div class="collapse d-lg-block" id="carFilters">

                <!-- FILTERS ARE OUTSIDE THE FORM -->
                <div class="row g-3 align-items-end mb-4 filter-form">

                    <!-- MAKE -->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-car-front-fill me-1 text-danger"></i> Make</label>

                        <select id="filterMake"
                                class="selectmenu form-select rounded-pill shadow-sm"
                                data-placeholder="Select Make">
                            <option value=""></option>
                            <?php foreach ($makes as $m): ?>
                                <option value="<?= $m ?>"
                                        <?= $searchModel->Make == $m ? "selected" : "" ?>>
                                            <?= $m ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- MODEL -->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-gear-wide-connected me-1 text-danger"></i> Model</label>

                        <select id="filterModel"
                                class="selectmenu form-select rounded-pill shadow-sm"
                                data-placeholder="Select Model">
                            <option value=""></option>
                            <?php foreach ($models as $m): ?>
                                <option value="<?= $m ?>"
                                        <?= $searchModel->Model == $m ? "selected" : "" ?>>
                                            <?= $m ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- YEAR -->
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <label class="form-label fw-semibold"><i class="bi bi-calendar3 me-1 text-danger"></i> Year</label>

                        <select id="filterYear"
                                class="selectmenu form-select rounded-pill shadow-sm"
                                data-placeholder="Select Year">
                            <option value=""></option>
                            <?php foreach ($buildYears as $y): ?>
                                <option value="<?= $y ?>"
                                        <?= $searchModel->BuildYr == $y ? "selected" : "" ?>>
                                            <?= $y ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>



                <!-- SEARCH FORM (ONLY GLOBAL SEARCH) -->
                <?php
                $form = ActiveForm::begin([
                    'method' => 'get',
                    'action' => ['site/car-listing'],
                    'options' => ['data-pjax' => 1, 'class' => 'row']
                ]);
                ?>

                <div class="col-12 mt-4">
                    <?=
                    Html::textInput(
                            'CarInfoSearch[globalSearch]',
                            $searchModel->globalSearch ?? '',
                            [
                                'id' => 'globalSearch',
                                'class' => 'form-control',
                                'autocomplete' => 'off',
                                'placeholder' => 'Add keywords…'
                            ]
                    )
                    ?>
                </div>

                <div class="col-6 mt-4">
                    <?=
                    Html::submitButton('<i class="bi bi-search"></i> Search',
                            ['class' => 'btn btn-danger w-100 fw-semibold rounded-pill'])
                    ?>
                </div>

                <div class="col-6 mt-4">
                    <button id="resetFilters"
                            type="button"
                            class="btn btn-warning w-100 fw-semibold rounded-pill">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset All
                    </button>
                </div>

                <?php ActiveForm::end(); ?>

            </div>
        </div>
    </div>
</section>

<!-- END FILTER SECTION -->


<!-- Car Listings -->
<section class="check-out-three" id="carList">
    <div class="container">
        <?php
        Pjax::begin([
            'id' => 'carListPjax',
            'enablePushState' => true, // ★ this allows browser back button
            'linkSelector' => '.pagination a', // ★ enables pagination links inside PJAX
            'timeout' => 8000
        ]);
        ?>

        <div class="section-title-three text-center sec-title-animation animation-style1">
            <div class="section-title-three__tagline-box">
                <span class="section-title-three__tagline">Check out Our Recent Cars</span>
            </div>
            <h2 class="section-title-three__title title-animation text-black">Vehicle list</h2>
        </div>

        <div class="row">
            <?php foreach ($dataProvider->getModels() as $data): ?>
                <?php
                // Decode image JSON safely
                $images = [];
                if (!empty($data->Images)) {
                    $decoded = json_decode($data->Images, true);
                    if (is_array($decoded) && !empty($decoded)) {
                        $images = $decoded;
                    }
                }
                $mainImage = !empty($images) ? $images[0] : 'https://melbournewholesale.au/images/logo/product-img-bn.png';
                ?>
                <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInLeft mt-6" data-wow-delay="100ms">
                    <div class="check-out-three__single">
                        <div class="check-out-three__img-box">
                            <div class="check-out-three__img">
                                <?php if ((int) $data->sold_status === 1): ?>
                                    <div class="sold-ribbon">
                                        <span>SOLD</span>
                                    </div>
                                <?php endif; ?>
                                <a href="<?=
                                Url::to([
                                    'site/car-details',
                                    'vin' => $data->VIN,
                                    'page' => $page,
                                    'per-page' => $perPage
                                ])
                                ?>">
                                    <img src="<?= Html::encode($mainImage) ?>" alt="<?= Html::encode($data->Make . ' ' . $data->Model) ?>">
                                </a>
                            </div>
                        </div>

                        <div class="check-out-three__content">
                            <div class="check-out-three__header">
                                <h3 class="check-out-three__title">
                                    <a href="<?=
                                    Url::to([
                                        'site/car-details',
                                   'vin' => $data->VIN,
                                        'page' => $page,
                                        'per-page' => $perPage
                                    ])
                                    ?>">
                                           <?= Html::encode($data->CompYr . ' ' . $data->Make . ' ' . $data->Model) ?>
                                    </a>
                                </h3>

                                <p class="text-white small mb-0">
                                    <?= Html::encode($data->Description ?: '—') ?>
                                </p>
                            </div>

                            <div class="car-card__details mt-2 ">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-speedometer2 text-danger me-2"></i><span><?= Html::encode($data->KM ?: '—') ?> km</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-gear-wide-connected text-danger me-2"></i><span><?= Html::encode($data->Transmission ?: '—') ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-fuel-pump text-danger me-2"></i><span><?= Html::encode($data->Fuel ?: '—') ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-calendar3 text-danger me-2"></i><span><?= Html::encode($data->CompMth ?: '-') ?>/<?= Html::encode($data->CompYr ?: '-') ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-gear-fill text-danger me-2"></i><span><?= Html::encode($data->Drive ?: '—') ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-car-front text-danger me-2"></i><span><?= Html::encode($data->Body ?: '—') ?></span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-people text-danger me-2"></i><span><?= Html::encode($data->Seats ?: '-') ?> Seats</span></div>
                                    </div>
                                    <div class="col-6">
                                        <div class="detail-item"><i class="bi bi-cpu-fill text-danger me-2"></i><span><?= Html::encode($data->Registration ?: '—') ?></span></div>
                                    </div>
                                </div>
                            </div>

                            <div class="check-out-three__view">
                                <a href="<?=
                                Url::to([
                                    'site/car-details',
                                    'vin' => $data->VIN,
                                    'page' => $page,
                                    'per-page' => $perPage
                                ])
                                ?>">
                                    View Details <span class="icon-arrow-right"></span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>

        <?php if (isset($pagination)): ?>
            <div class="pagination-wrap text-center mt-4 mb-4">
                <?=
                LinkPager::widget([
                    'pagination' => $pagination,
                    'prevPageLabel' => '«',
                    'nextPageLabel' => '»',
                    'options' => ['class' => 'pagination'],
                    'linkOptions' => ['class' => 'page-link'],
                    'disabledPageCssClass' => 'disabled',
                    'activePageCssClass' => 'active',
                ])
                ?>
            </div>
        <?php endif; ?>
        <?php Pjax::end(); ?>

    </div>
</section>
<?php
$this->registerJs(<<<'JS'

/************************************************************
 * INIT SELECT2
 ************************************************************/
function initSelect2() {
    if ($.fn.select2) {
        $('.selectmenu').select2({
            width: '100%',
            placeholder: function () {
                return $(this).data('placeholder');
            },
            allowClear: true
        });
    }
}
initSelect2();
$(document).on('pjax:end', initSelect2);


/************************************************************
 * AJAX FILTERING — Make / Model / Year
 ************************************************************/
$(document).on('change', '#filterMake, #filterModel, #filterYear', function () {

    $.post('/ajax/filter', {
        make: $('#filterMake').val(),
        model: $('#filterModel').val(),
        year: $('#filterYear').val()
    }, function (res) {

        updateDropdown('#filterMake', res.makes);
        updateDropdown('#filterModel', res.models);
        updateDropdown('#filterYear', res.years);

        initSelect2();
    }, 'json');
});

function updateDropdown(selector, list) {
    const dd = $(selector);
    const oldVal = dd.val();

    dd.empty().append(`<option value=""></option>`);
    (list || []).forEach(v => dd.append(`<option value="${v}">${v}</option>`));

    if (list && list.includes(oldVal)) dd.val(oldVal);
    dd.trigger('change.select2');
}



/************************************************************
 * TAGIFY — simplified, perfected, no JSON, no black input
 ************************************************************/
function initTagify() {
    const input = document.querySelector('#globalSearch');
    if (!input) return;

    // Remove old instance
    if (window.tagifyInstance) {
        try { window.tagifyInstance.destroy(); } catch (e) {}
        window.tagifyInstance = null;
    }

    // Start clean
    const raw = input.value.trim();
    input.value = ""; // prevent raw text from showing

    // Initialize Tagify
    window.tagifyInstance = new Tagify(input, {
        delimiters: ", ",   // comma or space
        enforceWhitelist: false,
        dropdown: { enabled: 0 },
        trim: true,
        maxTags: 20
    });

    if (!raw) return;

    // Convert URL encoded "audi%2Chardtop"
    let cleaned = '';
    try { cleaned = decodeURIComponent(raw); } catch (e) { cleaned = raw; }

    // Remove everything before "=" (e.g. CarInfoSearch=xxx)
    if (cleaned.includes("=")) {
        cleaned = cleaned.split("=").pop();
    }

    // Remove JSON-like {"value":"X"}
    cleaned = cleaned.replace(/\{.*?\}/g, "");

    // Convert multiple separators → comma
    cleaned = cleaned.replace(/[\s,]+/g, ",");

    // Split into keywords
    const parts = cleaned.split(",").map(s => s.trim()).filter(Boolean);

    if (parts.length) {
        window.tagifyInstance.addTags(parts);
    }
}

// Init Tagify
initTagify();

$(document).on('pjax:end', function () {
    setTimeout(initTagify, 30);
});



/************************************************************
 * FORM SUBMIT → convert Tagify tags → CSV
 ************************************************************/
$(document).on('submit', 'form[data-pjax]', function () {

    if (window.tagifyInstance) {
        const tags = window.tagifyInstance.value.map(t => t.value.trim());
        $('#globalSearch').val(tags.join(','));
    }

    // Remove old hidden fields
    $(this).find('input[name="CarInfoSearch[Make]"]').remove();
    $(this).find('input[name="CarInfoSearch[Model]"]').remove();
    $(this).find('input[name="CarInfoSearch[BuildYr]"]').remove();

    // Add new hidden fields
    $('<input type="hidden" name="CarInfoSearch[Make]">')
        .val($('#filterMake').val()).appendTo(this);
    $('<input type="hidden" name="CarInfoSearch[Model]">')
        .val($('#filterModel').val()).appendTo(this);
    $('<input type="hidden" name="CarInfoSearch[BuildYr]">')
        .val($('#filterYear').val()).appendTo(this);

    return true;
});



/************************************************************
 * RESET FILTERS
 ************************************************************/
$(document).on('click', '#resetFilters', function () {

    // Reset Select2 dropdowns
    $('#filterMake, #filterModel, #filterYear')
        .val('')
        .trigger('change.select2');

    // Reset Tagify
    if (window.tagifyInstance) {
        window.tagifyInstance.removeAllTags();
    }

    // Reload via PJAX
    $.pjax.reload({
        container: '#carListPjax',
        url: '/site/car-listing',
        timeout: 8000
    });
});



/************************************************************
 * SMOOTH SCROLL
 ************************************************************/
$(document).on('pjax:end', function () {
    $('html, body').animate(
        { scrollTop: ($('#carList').offset().top - 20) },
        400
    );
});

JS);
?>
