<?php
use yii\helpers\Url;
use yii\helpers\Html;
?>

<div class="row">
    <?php foreach ($dataProvider->getModels() as $data): ?>

        <?php
        $images = json_decode($data->Images, true);
        $mainImage = $images[0] ?? 'https://melbournewholesale.au/images/logo/product-img-bn.png';
        ?>

        <div class="col-xl-4 col-lg-6 col-md-6 mt-4">
            <div class="check-out-three__single">

                <a href="<?= Url::to(['site/car-details', 'slug' => $data->slug, 'hashId' => $data->hashId]) ?>">
                    <img src="<?= Html::encode($mainImage) ?>" class="img-fluid">
                </a>

                <h3 class="mt-3">
                    <a href="<?= Url::to(['site/car-details', 'slug' => $data->slug, 'hashId' => $data->hashId]) ?>">
                        <?= Html::encode($data->Make . ' ' . $data->Model) ?>
                    </a>
                </h3>

                <p><?= Html::encode($data->Description ?? '—') ?></p>

            </div>
        </div>

    <?php endforeach; ?>
</div>

<?php if (isset($pagination)): ?>
    <div class="pagination-wrap text-center mt-4">
        <?= yii\widgets\LinkPager::widget([
            'pagination' => $pagination,
            'prevPageLabel' => '«',
            'nextPageLabel' => '»',
        ]) ?>
    </div>
<?php endif; ?>
