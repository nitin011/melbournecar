<?php

use backend\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var backend\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'User Management';
$this->params['breadcrumbs'][] = $this->title;
?>

<section class="section">
    <div class="row">
        <div class="col-lg-12">

            <div class="card card-modern">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i><?= Html::encode($this->title) ?></h5>
                </div>

                <div class="card-body p-4">
                    <?php Pjax::begin(['timeout' => 10000]); ?>

                    <div class="inventory-table-wrap">
                        <?= GridView::widget([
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
                                    'attribute' => 'username',
                                    'format' => 'raw',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Username'],
                                    'value' => fn($model) => '<i class="bi bi-person-circle text-accent me-1"></i>' . Html::encode($model->username),
                                ],
                                [
                                    'attribute' => 'email',
                                    'format' => 'email',
                                    'format' => 'raw',
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm', 'placeholder' => 'Email'],
                                    'value' => fn($model) => '<i class="bi bi-envelope-fill text-primary me-1"></i>' . Html::encode($model->email),
                                    'contentOptions' => ['class' => 'text-muted'],
                                ],
                                [
                                    'attribute' => 'status',
                                    'label' => 'Status',
                                    'format' => 'raw',
                                    'value' => function ($model) {
                                        return match ($model->status) {
                                            8 => '<span class="badge bg-warning text-dark"><i class="bi bi-envelope-exclamation me-1"></i>Email Pending</span>',
//                                            9 => '<span class="badge bg-info text-dark"><i class="bi bi-person-check me-1"></i>Awaiting Approval</span>',
                                            10 => '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Active</span>',
                                            default => '<span class="badge bg-secondary">Unknown</span>',
                                        };
                                    },
                                    'filter' => [
                                        8 => 'Email Verification Pending',
//                                        9 => 'Admin Approval Pending',
                                        10 => 'Active',
                                    ],
                                    'filterInputOptions' => ['class' => 'form-control form-control-sm'],
                                    'contentOptions' => ['class' => 'text-center'],
                                ],
//                                [
//                                    'label' => 'Change Status',
//                                    'format' => 'raw',
//                                    'value' => function ($model) {
//                                        if ($model->status == 9) {
//                                            return Html::a(
//                                                '<i class="bi bi-person-check-fill me-1"></i> Activate',
//                                                ['user/toggle-status', 'id' => $model->id],
//                                                [
//                                                    'class' => 'btn btn-sm btn-success fw-semibold',
//                                                    'data-method' => 'post',
//                                                    'data-confirm' => 'Are you sure you want to activate this user?',
//                                                ]
//                                            );
//                                        } elseif ($model->status == 10) {
//                                            return Html::a(
//                                                '<i class="bi bi-person-dash-fill me-1"></i> Deactivate',
//                                                ['user/toggle-status', 'id' => $model->id],
//                                                [
//                                                    'class' => 'btn btn-sm btn-warning fw-semibold',
//                                                    'data-method' => 'post',
//                                                    'data-confirm' => 'Are you sure you want to deactivate this user?',
//                                                ]
//                                            );
//                                        }
//                                        return '<span class="text-muted">N/A</span>';
//                                    },
//                                    'contentOptions' => ['class' => 'text-center'],
//                                ],
                                [
                                    'class' => ActionColumn::class,
                                    'header' => 'Actions',
                                    'headerOptions' => ['class' => 'text-center compact-actions'],
                                    'contentOptions' => ['class' => 'text-center'],
                                    'template' => '{view} {delete}',
                                    'buttons' => [
                                        'view' => fn($url, $model) => Html::a(
                                            '<i class="bi bi-eye-fill"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-outline-primary action-btn',
                                                'title' => 'View User',
                                                'data-bs-toggle' => 'tooltip',
                                                'data-bs-title' => 'View Details',
                                            ]
                                        ),
                                        'delete' => fn($url, $model) => Html::a(
                                            '<i class="bi bi-trash3-fill"></i>',
                                            $url,
                                            [
                                                'class' => 'btn btn-outline-danger action-btn',
                                                'title' => 'Delete User',
                                                'data-confirm' => 'Are you sure you want to delete this user?',
                                                'data-method' => 'post',
                                                'data-bs-toggle' => 'tooltip',
                                                'data-bs-title' => 'Delete',
                                            ]
                                        ),
                                    ],
                                    'urlCreator' => function ($action, User $model, $key, $index, $column) {
                                        return Url::toRoute([$action, 'id' => $model->id]);
                                    },
                                ],
                            ],
                        ]); ?>
                    </div>

                    <?php Pjax::end(); ?>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
