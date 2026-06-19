<?php
/**
 * Backup of the first make showcase pattern.
 * Kept intentionally so the homepage can be reverted quickly if the newer option is not preferred.
 */
?>
<section class="make-showcase">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-4 col-lg-5 wow fadeInLeft" data-wow-delay="100ms">
                <div class="make-showcase__intro">
                    <div class="make-showcase__eyebrow">Inventory by make</div>
                    <h2 class="make-showcase__title">Find the badge that fits your next drive</h2>
                    <p class="make-showcase__text">Browse our active stock by brand and jump straight into the makes with cars available right now.</p>
                    <div class="make-showcase__total">
                        <span><?= Html::encode((string) $totalActiveCars) ?></span>
                        <p>active vehicles</p>
                    </div>
                    <a href="<?= Url::to(['site/car-listing']) ?>" class="thm-btn make-showcase__btn">View All Cars</a>
                </div>
            </div>
            <div class="col-xl-8 col-lg-7">
                <div class="make-showcase__grid">
                    <?php foreach (array_slice($makeStats, 0, 12) as $index => $make): ?>
                        <?php
                        $makeName = trim((string) ($make['Make'] ?? 'Other'));
                        $carCount = (int) ($make['car_count'] ?? 0);
                        $percentage = min(100, max(8, (int) round(($carCount / $maxMakeCount) * 100)));
                        $initial = strtoupper(substr($makeName, 0, 1));
                        $makeUrl = Url::to(['site/car-listing', 'CarInfoSearch' => ['Make' => $makeName]]);
                        ?>
                        <a class="make-showcase__card wow fadeInUp" data-wow-delay="<?= 80 + ($index * 45) ?>ms" href="<?= Html::encode($makeUrl) ?>">
                            <span class="make-showcase__mark"><?= Html::encode($initial) ?></span>
                            <span class="make-showcase__meta">
                                <strong><?= Html::encode($makeName) ?></strong>
                                <em><?= Html::encode((string) $carCount) ?> <?= $carCount === 1 ? 'car' : 'cars' ?> available</em>
                            </span>
                            <span class="make-showcase__meter" aria-hidden="true">
                                <span style="width: <?= Html::encode((string) $percentage) ?>%;"></span>
                            </span>
                            <span class="make-showcase__arrow icon-arrow-right"></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
