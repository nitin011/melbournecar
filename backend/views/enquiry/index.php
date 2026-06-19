<?php

use backend\models\Enquiry;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\EnquirySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
$this->title = 'Enquiries';
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="bi bi-chat-left-text-fill me-2"></i><?= Html::encode($this->title) ?></h5>
                </div>

                <div class="card-body p-4">
                    <div class="inventory-table-wrap">
                        <?=
                        GridView::widget([
                            'dataProvider' => $dataProvider,
                            'filterModel' => $searchModel,
                            'layout' => "{summary}\n{items}\n{pager}",
                            'summaryOptions' => ['class' => 'inventory-summary'],
                            'filterRowOptions' => ['class' => 'inventory-filter-row'],
                            'rowOptions' => ['class' => 'inventory-row'],
                            'tableOptions' => ['class' => 'table table-modern table-hover table-sm align-middle text-nowrap mb-0 inventory-grid'],
                            'pager' => [
                                'class' => 'yii\bootstrap5\LinkPager',
                                'options' => ['class' => 'pagination justify-content-center mt-4'],
                            ],
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'header' => '#',
                                    'headerOptions' => ['class' => 'text-center compact-number'],
                                    'contentOptions' => ['class' => 'text-center fw-bold'],
                                ],
                                [
                                    'attribute' => 'name',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Name'],
                                ],
                                [
                                    'attribute' => 'mobile',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Mobile'],
                                ],
                                [
                                    'attribute' => 'email',
                                    'format' => 'email',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Email'],
                                ],
                                [
                                    'attribute' => 'car_id',
                                    'label' => 'Car ID',
                                    'headerOptions' => ['class' => 'text-center compact-id'],
                                    'contentOptions' => ['class' => 'text-center fw-semibold'],
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Car ID'],
                                ],
                                [
                                    'attribute' => 'status',
                                    'format' => 'raw',
                                    'value' => static fn($model) => $model->status == 0
                                            ? '<span class="badge bg-secondary">Inactive</span>'
                                            : '<span class="badge bg-success">Active</span>',
                                    'filter' => Html::activeDropDownList($searchModel, 'status', ["0" => "Inactive", "1" => "Active"], [
                                        'class' => 'form-control form-control-sm',
                                        'prompt' => 'All',
                                    ]),
                                    'contentOptions' => ['class' => 'text-center'],
                                ],
                                [
                                    'class' => ActionColumn::class,
                                    'header' => 'Actions',
                                    'template' => '{view} {delete}',
                                    'headerOptions' => ['class' => 'text-center compact-actions'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'buttons' => [
                                        'view' => static fn($url) => Html::a('<i class="bi bi-eye-fill"></i>', $url, [
                                            'class' => 'btn btn-outline-primary action-btn',
                                            'title' => 'View',
                                        ]),
                                        'delete' => static fn($url) => Html::a('<i class="bi bi-trash3-fill"></i>', $url, [
                                            'class' => 'btn btn-outline-danger action-btn',
                                            'title' => 'Delete',
                                            'data-confirm' => 'Are you sure?',
                                            'data-method' => 'post',
                                        ]),
                                    ],
                                    'urlCreator' => static function ($action, Enquiry $model, $key, $index, $column) {
                                        return Url::toRoute([$action, 'id' => $model->id]);
                                    },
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
