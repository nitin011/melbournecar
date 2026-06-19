<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\Enquiry $model */

$this->title = 'Update Car Info: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Car Information', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="car-info-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
