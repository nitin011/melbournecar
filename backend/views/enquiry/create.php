<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\models\Enquiry $model */

$this->title = 'Create Enquiry';
$this->params['breadcrumbs'][] = ['label' => 'Enquiries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="enquiry-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>