<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\User $model */

$this->title = $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="user-view">

    <div class="card card-modern mb-4">
        <div class="card-body d-flex flex-column flex-md-row align-items-start gap-3 gap-md-0 justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div>
                    <img src="<?= Yii::$app->request->baseUrl ?>/img/profile-img.jpg"
                         alt="Avatar" class="rounded-circle shadow-sm" style="width:84px; height:84px; object-fit:cover;">
                </div>
                <div>
                    <h4 class="mb-1 fw-bold text-accent">
                        <i class="bi bi-person-circle me-2"></i><?= Html::encode($this->title) ?>
                    </h4>
                    <p class="text-muted mb-1"><i class="bi bi-envelope-fill me-1"></i> <?= Html::encode($model->email) ?></p>

                    <!-- Role + Status badges -->
                    <div class="mt-2">
                        <?php
                        $roleLabel = ($model->role == 10) ? 'USER' : 'ADMIN';
                        $roleClass = ($model->role == 10) ? 'badge bg-secondary' : 'badge bg-warning text-dark';
                        ?>
                        <span class="<?= $roleClass ?>"><i class="bi bi-person-badge me-1"></i><?= $roleLabel ?></span>

                        <?php
                        switch ($model->status) {
                            case 8:
                                $statusHtml = '<span class="badge bg-warning text-dark ms-2"><i class="bi bi-envelope-exclamation me-1"></i>Email Pending</span>';
                                break;
                            case 9:
                                $statusHtml = '<span class="badge bg-info text-dark ms-2"><i class="bi bi-person-check me-1"></i>Awaiting Approval</span>';
                                break;
                            case 10:
                                $statusHtml = '<span class="badge bg-success ms-2"><i class="bi bi-check-circle me-1"></i>Active</span>';
                                break;
                            default:
                                $statusHtml = '<span class="badge bg-secondary ms-2">Unknown</span>';
                        }
                        echo $statusHtml;
                        ?>
                    </div>
                </div>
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
    </div>

    <!-- Details Card -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card card-modern h-100">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Account Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0 text-light">
                        <tbody>
                            <tr>
                                <th style="width:40%;">Username</th>
                                <td><?= Html::encode($model->username) ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= Html::encode($model->email) ?></td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td><?= $roleLabel ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><?= strip_tags($statusHtml) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Meta / Activity Card -->
        <div class="col-lg-6">
            <div class="card card-modern h-100">
                <div class="card-header-modern">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Meta</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0 text-light">
                        <tbody>
                            <tr>
                                <th style="width:40%;">Created At</th>
                                <td><?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at) : '—' ?></td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td><?= $model->updated_at ? Yii::$app->formatter->asDatetime($model->updated_at) : '—' ?></td>
                            </tr>
                            <tr>
                                <th>Last Login</th>
                                <td><?= property_exists($model, 'last_login') && $model->last_login ? Yii::$app->formatter->asDatetime($model->last_login) : '—' ?></td>
                            </tr>
                            <tr>
                                <th>IP</th>
                                <td><?= Html::encode($model->last_ip ?? '—') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
