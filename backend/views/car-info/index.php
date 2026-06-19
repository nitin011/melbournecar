<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\CarInfoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Car Information';
$this->params['breadcrumbs'][] = $this->title;
?>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5><i class="bi bi-car-front-fill me-2"></i><?= Html::encode($this->title) ?></h5>
                </div>

                <!-- 🔍 Search -->
                <div class="inventory-toolbar px-3 px-lg-4 py-3">
                    <?=
                    Html::beginForm(
                            ['car-info/index'],
                            'get',
                            ['id' => 'globalSearchForm', 'class' => 'row g-2 align-items-end']
                    )
                    ?>

                    <!-- 🔍 Search input -->
                    <div class="col-12 col-lg-5">
                        <label class="form-label small text-muted mb-1">Quick search</label>
                        <?=
                        Html::textInput(
                                'CarInfoSearch[globalSearch]',
                                $searchModel->globalSearch,
                                [
                                    'class' => 'form-control form-control-sm',
                                    'placeholder' => 'Search Car ID, make, model, VIN, rego...',
                                ]
                        )
                        ?>
                    </div>

                    <!-- 🔎 Search button -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <?=
                        Html::submitButton(
                                '<i class="bi bi-search"></i> Search',
                                ['class' => 'btn btn-primary btn-sm w-100', 'id' => 'submitSearch']
                        )
                        ?>
                    </div>

                    <!-- ❌ Clear button -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <?=
                        Html::a(
                                '<i class="bi bi-x-circle"></i> Clear',
                                ['car-info/index'],
                                ['class' => 'btn btn-outline-secondary btn-sm w-100', 'id' => 'clearSearch']
                        )
                        ?>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 text-lg-end">
                        <?=
                        Html::a(
                                '<i class="bi bi-file-earmark-excel me-1"></i> Export Excel',
                                array_merge(['car-info/export-excel'], Yii::$app->request->queryParams),
                                ['class' => 'btn btn-success btn-sm w-100 w-lg-auto']
                        )
                        ?>
                    </div>

                    <?= Html::endForm() ?>
                </div>

                <div class="card-body p-4">

                    <!-- ✅ Responsive scroll wrapper -->
                    <div class="table-scroll-container">
                        <?=
                        GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'layout' => "{summary}\n{items}\n{pager}",
                            'summaryOptions' => ['class' => 'inventory-summary'],
                            'filterRowOptions' => ['class' => 'inventory-filter-row'],
                            'rowOptions' => ['class' => 'inventory-row'],
                            'tableOptions' => [
                                'class' => 'table table-modern table-hover table-sm align-middle text-nowrap mb-0 inventory-grid'
                            ],
                            'pager' => [
                                'class' => 'yii\bootstrap5\LinkPager',
                                'options' => ['class' => 'pagination justify-content-center mt-4'],
                            ],
                            // Enable sorting UI clearly
                            'sorter' => [
                                'class' => 'yii\grid\LinkSorter',
                            ],
                            'columns' => [
                                /* ================= SERIAL ================= */
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'header' => '#',
                                    'headerOptions' => ['class' => 'text-center compact-number'],
                                    'contentOptions' => ['class' => 'text-center fw-bold'],
                                ],
                                [
                                    'attribute' => 'CID',
                                    'label' => 'Car ID',
                                    'headerOptions' => ['class' => 'text-center compact-id'],
                                    'contentOptions' => ['class' => 'text-center fw-semibold'],
                                    'filterInputOptions' => [
                                        'class' => 'form-control form-control-sm',
                                        'placeholder' => 'Car ID',
                                    ],
                                ],
                                /* ================= IMAGE ================= */
                                [
                                    'label' => 'Image',
                                    'format' => 'raw',
                                    'headerOptions' => ['class' => 'text-center compact-image'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'value' => static function ($model) {

                                        $default = 'https://melbournewholesale.au/images/logo/product-img-bn.png';
                                        $imageUrl = $default;

                                        if ($model->Images) {
                                            $images = json_decode($model->Images, true);
                                            if (is_array($images) && !empty($images[0])) {
                                                $imageUrl = $images[0];
                                            }
                                        }

                                        return Html::a(
                                                Html::img($imageUrl, [
                                                    'class' => 'inventory-thumb shadow-sm',
                                                ]),
                                                $imageUrl,
                                                [
                                                    'class' => 'glightbox',
                                                    'data-gallery' => 'car-thumbs',
                                                    'data-title' => Html::encode("{$model->Make} {$model->Model} ({$model->BuildYr})"),
                                                ]
                                        );
                                    },
                                    'enableSorting' => false, // 👈 important
                                ],
                                [
                                    'attribute' => 'BuildYr',
                                    'label' => 'Build',
                                    'headerOptions' => ['class' => 'text-center compact-year'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'filterInputOptions' => [
                                        'class' => 'form-control form-control-sm',
                                        'placeholder' => 'Year',
                                    ],
                                    // ✅ Display month name
                                    'value' => static fn($m) => Html::encode($m->BuildMth . '/' . $m->BuildYr),
                                ],
                                /* ================= MAKE ================= */
                                [
                                    'attribute' => 'Make',
                                    'format' => 'raw',
                                    // ✅ Dropdown filter
                                    'filter' => Html::activeDropDownList(
                                            $searchModel,
                                            'Make',
                                            $makeList,
                                            [
                                                'class' => 'form-control form-control-sm',
                                                'prompt' => 'All makes',
                                            ]
                                    ),
                                    'value' => static fn($m) =>
                                    '<span class="fw-bold">' . Html::encode($m->Make) . '</span>',
                                ],
                                /* ================= MODEL ================= */
                                [
                                    'attribute' => 'Model',
                                    // ✅ Dropdown filter
                                    'filter' => Html::activeDropDownList(
                                            $searchModel,
                                            'Model',
                                            $modelList,
                                            [
                                                'class' => 'form-control form-control-sm',
                                                'prompt' => 'All models',
                                            ]
                                    ),
                                    'value' => static fn($m) => Html::encode($m->Model),
                                ],
                                [
                                    'attribute' => 'Variant',
                                    'headerOptions' => ['class' => 'compact-text'],
                                    'contentOptions' => ['class' => 'compact-text'],
                                    'filterInputOptions' => [
                                        'class' => 'form-control form-control-sm',
                                        'placeholder' => 'Variant',
                                    ],
                                    'value' => static fn($m) => Html::encode($m->Variant),
                                ],
                                [
                                    'attribute' => 'Registration',
                                    'label' => 'Rego',
                                    'headerOptions' => ['class' => 'text-center compact-rego'],
                                    'contentOptions' => ['class' => 'text-center text-primary fw-semibold'],
                                    'filterInputOptions' => [
                                        'class' => 'form-control form-control-sm',
                                        'placeholder' => 'Rego',
                                    ],
                                    'value' => static fn($m) => Html::encode($m->Registration),
                                ],
                                [
                                    'attribute' => 'KM',
                                    'label' => 'KM',
                                    'headerOptions' => ['class' => 'text-center compact-km'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'filterInputOptions' => [
                                        'class' => 'form-control form-control-sm',
                                        'placeholder' => 'KM',
                                    ],
                                ],
                                [
                                    'attribute' => 'CompYr',
                                    'label' => 'Compliance',
                                    'headerOptions' => ['class' => 'text-center compact-year'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'filterInputOptions' => [
                                        'class' => 'form-control form-control-sm',
                                        'placeholder' => 'Year',
                                    ],
                                    // ✅ Display month name
                                    'value' => static fn($m) => Html::encode($m->CompMth . '/' . $m->CompYr),
                                ],
                                [
                                    'attribute' => 'VIN',
                                    'headerOptions' => ['class' => 'compact-vin'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'filterInputOptions' => [
                                        'class' => 'form-control form-control-sm',
                                        'placeholder' => 'VIN',
                                    ],
                                ],
                                /* ================= SOLD STATUS ================= */
                                [
                                    'attribute' => 'sold_status',
                                    'format' => 'raw',
                                    'contentOptions' => ['class' => 'text-center'],
                                    // ✅ Dropdown filter
                                    'filter' => Html::activeDropDownList(
                                            $searchModel,
                                            'sold_status',
                                            [
                                                0 => 'Available',
                                                1 => 'Sold',
                                            ],
                                            [
                                                'class' => 'form-control form-control-sm',
                                                'prompt' => 'All',
                                            ]
                                    ),
                                    'value' => static function ($m) {
                                        $isSold = (bool) $m->sold_status;

                                        return Html::tag(
                                                'span', ($isSold ? 'Sold' : 'Available'),
                                                [
                                                    'class' => 'badge clickable-status ' .
                                                    ($isSold ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success'),
                                                    'data-id' => $m->id,
                                                    'data-type' => 'sold',
                                                    'role' => 'button',
                                                ]
                                        );
                                    },
                                ],
                                /* ================= CAR STATUS ================= */
                                [
                                    'attribute' => 'car_status',
                                    'label' => 'Car Status',
                                    'format' => 'raw',
                                    'contentOptions' => ['class' => 'text-center'],
                                    // ✅ Dropdown filter
                                    'filter' => Html::activeDropDownList(
                                            $searchModel,
                                            'car_status',
                                            [
                                                1 => 'Active',
                                                0 => 'Inactive',
                                            ],
                                            [
                                                'class' => 'form-control form-control-sm',
                                                'prompt' => 'All',
                                            ]
                                    ),
                                    'value' => static function ($m) {
                                        $active = (bool) $m->car_status;

                                        return Html::tag(
                                                'span', ($active ? 'Active' : 'Inactive'),
                                                [
                                                    'class' => 'badge clickable-status ' .
                                                    ($active ? 'bg-info text-dark' : 'bg-secondary'),
                                                    'data-id' => $m->id,
                                                    'data-type' => 'car',
                                                    'role' => 'button',
                                                ]
                                        );
                                    },
                                ],
                                /* ================= ACTIONS ================= */
                                [
                                    'class' => 'yii\grid\ActionColumn',
                                    'header' => 'Actions',
                                    'template' => '{view} {delete}',
                                    'headerOptions' => ['class' => 'text-center compact-actions'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'buttons' => [
                                        'view' => static fn($url) =>
                                        Html::a('<i class="bi bi-eye-fill"></i>', $url, [
                                            'class' => 'btn btn-outline-primary btn-sm me-1',
                                            'title' => 'View',
                                        ]),
                                        'delete' => static fn($url) =>
                                        Html::a('<i class="bi bi-trash-fill"></i>', $url, [
                                            'class' => 'btn btn-outline-danger btn-sm',
                                            'title' => 'Delete',
                                            'data-confirm' => 'Are you sure?',
                                            'data-method' => 'post',
                                        ]),
                                    ],
                                ],
                            ],
                        ]);
                        ?>

                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    })
</script>
<?php
$toggleSoldUrl = \yii\helpers\Url::to(['car-info/toggle-sold']);
$toggleCarUrl = \yii\helpers\Url::to(['car-info/toggle-car']);
$pjaxId = '#w0-pjax'; // Change if your Pjax ID differs

$js = <<<JS
$(document).on('click', '.clickable-status', function() {
    const el = $(this);
    const id = el.data('id');
    const type = el.data('type'); // sold or car
    const actionUrl = type === 'sold' ? '{$toggleSoldUrl}' : '{$toggleCarUrl}';

    if (confirm('Are you sure you want to update this status?')) {
        $.ajax({
            url: actionUrl + '?id=' + id,
            type: 'POST',
            success: function(res) {
                if (res.success) {
                    $.pjax.reload({container: '{$pjaxId}', async: false});
                } else {
                    alert('Failed to update status.');
                }
            },
            error: function() {
                alert('An error occurred while updating.');
            }
        });
    }
});
JS;
$this->registerJs($js);
?>
<?php
// ✅ Include GLightbox
$this->registerCssFile('https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js', [
    'position' => \yii\web\View::POS_END
]);

// ✅ Initialize GLightbox
$script = <<<JS
const lightbox = GLightbox({
  selector: '.glightbox',
  touchNavigation: true,
  loop: true,
  zoomable: true,
});
JS;
$this->registerJs($script);

// ✅ Add horizontal scroll CSS
$this->registerCss("
.table-scroll-container {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
    white-space: nowrap;
    border-radius: 12px;
    border: 1px solid #e8edf3;
    background: #fff;
}
.table-scroll-container::-webkit-scrollbar {
    height: 10px;
}
.table-scroll-container::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 5px;
}
.table-scroll-container::-webkit-scrollbar-thumb:hover {
    background: #999;
}
.table-scroll-container::-webkit-scrollbar-track {
    background: #f9f9f9;
}
.inventory-toolbar {
    background: #f8fafc;
    border-bottom: 1px solid #edf1f5;
}
.inventory-toolbar .form-control,
.inventory-toolbar .btn {
    min-height: 34px;
}
@media (min-width: 992px) {
    .inventory-toolbar .w-lg-auto {
        width: auto !important;
    }
}
.inventory-summary {
    margin: 0 0 10px;
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
}
.inventory-grid {
    font-size: 12px;
}
.inventory-grid thead th {
    background: #111827;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .02em;
    padding: 8px 10px;
    vertical-align: middle;
}
.inventory-grid thead th a {
    color: #fff;
}
.inventory-filter-row td {
    background: #f8fafc;
    padding: 6px 8px;
}
.inventory-filter-row .form-control,
.inventory-filter-row .form-select,
.inventory-filter-row select {
    min-width: 92px;
    height: 31px;
    padding: 4px 8px;
    font-size: 12px;
    border-color: #dbe3ec;
    border-radius: 6px;
}
.inventory-row td {
    padding: 7px 10px;
    border-color: #eef2f6;
}
.inventory-row:hover td {
    background: #fbfdff;
}
.inventory-thumb {
    width: 72px;
    height: 46px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
}
.inventory-grid .badge {
    min-width: 68px;
    padding: 6px 8px;
    border-radius: 999px;
    font-size: 11px;
}
.compact-number {
    width: 44px;
}
.compact-id {
    min-width: 92px;
}
.compact-image {
    min-width: 90px;
}
.compact-year {
    min-width: 105px;
}
.compact-rego {
    min-width: 105px;
}
.compact-km {
    min-width: 95px;
}
.compact-vin {
    min-width: 150px;
}
.compact-actions {
    min-width: 92px;
}
.compact-text {
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
}
");
?>
