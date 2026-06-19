<?php

use frontend\assets\AppAsset;
use yii\bootstrap5\Html;
use yii\web\JqueryAsset;

JqueryAsset::register($this);
AppAsset::register($this);

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>

    <title><?= Html::encode($this->title) ?></title>

    <link rel="icon" type="image/png" sizes="32x32" href="<?= Yii::$app->request->baseUrl ?>/images/logo/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= Yii::$app->request->baseUrl ?>/images/logo/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= Yii::$app->request->baseUrl ?>/images/logo/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <?php $this->head() ?>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", Arial, sans-serif;
            background:
                radial-gradient(circle at top, rgba(229, 9, 9, 0.18), transparent 35%),
                linear-gradient(135deg, #050505 0%, #111111 45%, #050505 100%);
            color: #fff;
        }

        .maintenance-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .maintenance-page::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: url("<?= Yii::$app->request->baseUrl ?>/images/shapes/body-bg-shape.jpg");
            background-size: cover;
            background-position: center;
            opacity: 0.08;
        }

        .maintenance-box {
            position: relative;
            z-index: 2;
            max-width: 850px;
            width: 100%;
            padding: 55px 35px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(10px);
        }

        .maintenance-logo {
            max-width: 560px;
            width: 100%;
            margin-bottom: 38px;
        }

        .maintenance-kicker {
            display: inline-block;
            margin-bottom: 18px;
            padding: 9px 20px;
            border-radius: 50px;
            background: rgba(229, 9, 9, 0.16);
            color: #ff2b2b;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 13px;
        }

        .maintenance-title {
            font-size: 44px;
            line-height: 1.15;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .maintenance-text {
            max-width: 650px;
            margin: 0 auto 30px;
            color: #d8d8d8;
            font-size: 18px;
            line-height: 1.7;
        }

        .maintenance-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 28px;
            border-radius: 50px;
            background: #e50909;
            color: #fff;
            font-weight: 700;
            box-shadow: 0 12px 35px rgba(229, 9, 9, 0.35);
        }

        @media (max-width: 576px) {
            .maintenance-box {
                padding: 42px 22px;
            }

            .maintenance-logo {
                max-width: 330px;
                margin-bottom: 30px;
            }

            .maintenance-title {
                font-size: 30px;
            }

            .maintenance-text {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
<?php $this->beginBody() ?>

<?= $content ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage(); ?>