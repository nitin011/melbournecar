<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\User $model */

$this->title = 'Create User';
$this->params['breadcrumbs'][] = ['label' => 'Users', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="service-list-index">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= Html::encode($this->title) ?></h5>

                        <?=
                        $this->render('_form', [
                            'model' => $model,
                        ])
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>