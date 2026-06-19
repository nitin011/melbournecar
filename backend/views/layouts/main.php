<?php

use backend\assets\AppAsset;
use yii\bootstrap5\Html;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'Admin Dashboard') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <?php $this->head() ?>
</head>

<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center shadow-sm">
    <div class="d-flex align-items-center justify-content-between">
        <a href="<?= Yii::getAlias('@web') ?>" class="logo d-flex align-items-center">
            <img src="<?= Yii::$app->request->baseUrl ?>/img/footer-logo.png" alt="Logo" class="dash-logo me-2">
        </a>
        <i class="bi bi-list toggle-sidebar-btn fs-4 ms-2"></i>
    </div>

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center mb-0">

            <!-- Search (mobile only) -->
            <li class="nav-item d-block d-lg-none">
                <a class="nav-link nav-icon search-bar-toggle" href="#">
                    <i class="bi bi-search"></i>
                </a>
            </li>

            <!-- Profile Dropdown -->
            <li class="nav-item dropdown pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    <img src="<?= Yii::$app->request->baseUrl ?>/img/profile-img.jpg" alt="Profile" class="rounded-circle" width="36" height="36">
                    <span class="d-none d-md-block dropdown-toggle ps-2">Super Admin</span>
                </a>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile shadow-sm">
                    <li class="dropdown-header text-center">
                        <img src="<?= Yii::$app->request->baseUrl ?>/img/profile-img.jpg" class="rounded-circle mb-2" width="60" alt="">
                        <h6 class="mb-0">Super Admin</h6>
                        <small class="text-muted">Administrator</small>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <?= Html::a('<i class="bi bi-box-arrow-right me-2 text-danger"></i> Logout', ['/site/logout'], [
                            'data-method' => 'post',
                            'class' => 'dropdown-item d-flex align-items-center fw-semibold'
                        ]) ?>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</header>
<!-- ======= End Header ======= -->

<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <!-- Dashboard -->
        <li class="nav-item">
            <a class="nav-link <?= Yii::$app->controller->id === 'site' ? '' : 'collapsed' ?>" href="<?= Yii::getAlias('@web') ?>">
                <i class="bi bi-speedometer2 text-primary"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-heading mt-3">Page Sections</li>

        <!-- User Management -->
        <li class="nav-item">
            <a class="nav-link <?= Yii::$app->controller->id === 'user' ? '' : 'collapsed' ?>" href="<?= Yii::getAlias('@web') ?>/user/index">
                <i class="bi bi-person-lines-fill text-success"></i>
                <span>User List</span>
            </a>
        </li>

        <!-- Car Management -->
        <li class="nav-item">
            <a class="nav-link <?= Yii::$app->controller->id === 'car-info' ? '' : 'collapsed' ?>" href="<?= Yii::getAlias('@web') ?>/car-info/index">
                <i class="bi bi-car-front-fill text-info"></i>
                <span>Car List</span>
            </a>
        </li>

        <!-- Admin Management -->
        <li class="nav-item">
            <a class="nav-link <?= Yii::$app->controller->id === 'admin-user' ? '' : 'collapsed' ?>" href="<?= Yii::getAlias('@web') ?>/admin-user/index">
                <i class="bi bi-person-gear text-warning"></i>
                <span>Admin Management</span>
            </a>
        </li>

        <!-- Settings -->
<!--        <li class="nav-item">
            <a class="nav-link collapsed" href="#">
                <i class="bi bi-gear-fill text-secondary"></i>
                <span>Settings</span>
            </a>
        </li>-->

    </ul>
</aside>
<!-- ======= End Sidebar ======= -->

<!-- ======= Main Content ======= -->
<main id="main" class="main p-3 bg-light">
    <div class="pagetitle mb-3">
        <h1 class="h4 fw-bold">
            <i class="bi bi-layout-text-sidebar-reverse me-2 text-primary"></i>
            <?= Html::encode($this->title) ?>
        </h1>
        <nav>
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= Yii::getAlias('@web') ?>">
                        <i class="bi bi-house-door-fill"></i> Home
                    </a>
                </li>
                <li class="breadcrumb-item active"><?= Html::encode($this->title) ?></li>
            </ol>
        </nav>
    </div>

    <?= $content ?>
</main>
<!-- ======= End Main Content ======= -->

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
