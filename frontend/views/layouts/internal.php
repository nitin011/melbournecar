<?php
/** @var \yii\web\View $this */

/** @var string $content */
use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Url;
use yii\web\JqueryAsset;
use yii\widgets\PjaxAsset;

JqueryAsset::register($this);
PjaxAsset::register($this);
AppAsset::register($this);
$currentRoute = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
$accountName = '';
$accountMeta = '';
$accountInitial = 'A';
if (!Yii::$app->user->isGuest && Yii::$app->user->identity) {
    $identity = Yii::$app->user->identity;
    $accountName = trim((string) ($identity->username ?? ''));
    $accountMeta = trim((string) ($identity->email ?? ''));
    if ($accountName === '') {
        $accountName = $accountMeta !== '' ? $accountMeta : 'Account';
        $accountMeta = '';
    }
    if ($accountMeta === '' || $accountMeta === $accountName) {
        $accountMeta = 'Signed in';
    }
    $accountInitial = strtoupper(substr($accountName, 0, 1));
}
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>

        <link rel="icon" type="image/png" sizes="32x32" href="<?= Yii::$app->request->baseUrl ?>/images/logo/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="<?= Yii::$app->request->baseUrl ?>/images/logo/favicon-16x16.png">
        <link rel="apple-touch-icon" sizes="180x180" href="<?= Yii::$app->request->baseUrl ?>/images/logo/apple-touch-icon.png">
        <link rel="manifest" href="<?= Yii::$app->request->baseUrl ?>/images/logo/site.webmanifest">
        <!-- fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap" rel="stylesheet">

        <?php $this->head() ?>
    </head>
    <body class="custom-cursor">

        <?php $this->beginBody() ?>
        <div class="body-bg-shape" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/shapes/body-bg-shape.jpg);"></div>
        <div class="custom-cursor__cursor"></div>
        <div class="custom-cursor__cursor-two"></div>
        <div class="page-wrapper">
            <header class="main-header">
                <div class="main-menu-two__top">
                    <div class="container">
                        <div class="main-menu-two__top-inner">
                            <ul class="list-unstyled main-menu-two__contact-list">
                                <li>
                                    <div class="text">
                                        <p><span>Address</span> : Unit 3/365 Plummer Street, Port Melbourne, VIC - 3207</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="text">
                                        <p> <span>Email</span> : <a href="mailto:chris@melbournewholesale.com.au">info@melbournewholesale.com.au</a></p>
                                    </div>
                                </li>
                            </ul>
                            <div class="main-menu-two__top-right">
                                <ul class="list-unstyled main-menu-two__top-menu">
                                    <?php if (Yii::$app->user->isGuest): ?>
                                        <li><a href="<?= Url::to(['site/login']) ?>">Log In</a></li>
                                        <li><a href="<?= Url::to(['site/signup']) ?>">Sign Up</a></li>
                                    <?php else: ?>
                                        <li><?=
                                            Html::a(
                                                    'Log Out',
                                                    ['site/logout'],
                                                    ['data-method' => 'post', 'class' => 'logout-link']
                                            )
                                            ?>
                                        </li>
                                    <?php endif; ?>

                                    <li><a href="<?= Url::to(['site/contact']) ?>">Contact</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <nav class="main-menu">
                    <div class="main-menu__wrapper">
                        <div class="main-menu__wrapper-inner">
                            <div class="main-menu__left">
                                <div class="main-menu__logo">
                                    <a href="<?= Yii::$app->homeUrl ?>"><img class="logo-img" src="<?= Yii::$app->request->baseUrl ?>/images/logo/logo-bn.png" alt=""></a>
                                </div>
                            </div>
                            <div class="main-menu__middle-box">
                                <div class="main-menu__main-menu-box">
                                    <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                                    <ul class="main-menu__list">
                                        <li class="<?= $currentRoute === 'site/index' ? 'current' : '' ?>">
                                            <a href="<?= Yii::$app->homeUrl ?>">Home</a>
                                        </li>
                                        <li class="<?= $currentRoute === 'site/about' ? 'current' : '' ?>">
                                            <a href="<?= Url::to(['site/about']) ?>">About Us</a>
                                        </li>
                                        <li class="<?= $currentRoute === 'site/car-listing' ? 'current' : '' ?>">
                                            <a href="<?= Url::to(['site/car-listing']) ?>">Car Listings</a>
                                        </li>
                                        <li class="<?= $currentRoute === 'site/contact' ? 'current' : '' ?>">
                                            <a href="<?= Url::to(['site/contact']) ?>">Contact</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </header>
            <div class="stricky-header stricked-menu main-menu main-menu-two">
                <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
            </div><!-- /.sticky-header -->

            <?= $content ?>

            <footer class="site-footer site-footer-two">
                <div class="container">
                    <div class="site-footer__top-inner">
                        <div class="row">
                            <div class="col-xl-3 col-lg-3 col-md-4">
                                <div class="footer-widget__about">
                                    <div class="footer-widget__about-logo">
                                        <a href="<?= Yii::$app->request->baseUrl ?>"><img class="foot-logo-img" src="<?= Yii::$app->request->baseUrl ?>/images/logo/footer-logo-bn.png" alt=""></a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-3 col-md-3 wow fadeInUp" data-wow-delay="200ms">
                                <div class="footer-widget__links">
                                    <h4 class="footer-widget__title">Useful Links</h4>
                                    <ul class="footer-widget__cases-list list-unstyled">
                                         <li><a href="<?= Url::to(['site/about']) ?>">About Us</a></li>
                                        <li><a href="<?= Url::to(['site/car-listing']) ?>">Car Listings</a></li>
                                        <li><a href="<?= Url::to(['site/contact']) ?>">Contact</a></li>
                                        <?php if (Yii::$app->user->isGuest): ?>
                                            <li><a href="<?= Url::to(['site/login']) ?>">Log In</a></li>
                                            <li><a href="<?= Url::to(['site/signup']) ?>">Sign Up</a></li>
                                        <?php endif; ?>

                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-3 wow fadeInUp" data-wow-delay="300ms">
                                <div class="footer-widget__address">
                                    <h3 class="footer-widget__title">Address</h3>
                                    <ul class="footer-widget__address-list list-unstyled">
                                        <li>
                                            <p> Unit 3/365 Plummer Street, Port <br>
                                                Melbourne, VIC - 3207</p>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-3 wow fadeInUp" data-wow-delay="400ms">
                                <div class="footer-widget__get-in-touch">
                                    <h3 class="footer-widget__title">Get In Touch</h3>
                                    <ul class="footer-widget__get-in-touch-list list-unstyled">
                                        <li>
                                            <a href="mailto:chris@melbournewholesale.com.au">info@melbournewholesale.com.au</a>
                                        </li>
                                        <li>
                                            <a href="tel:+61 (03) 9681 9928" class="footer-widget__get-in-touch-text-bold">
                                                (03) 9681 9928</a>
                                        </li>
                                    </ul>
                                    <div class="site-footer__social">
                                        <a href="#"><i class="icon-facebook"></i></a>
                                        <a href="#"><i class="icon-twitter"></i></a>
                                        <a href="#"><i class="icon-instagram"></i></a>
                                        <a href="#"><i class="icon-instagram-1"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="site-footer__bottom">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="site-footer__bottom-inner">
                                    <div class="site-footer__copyright">
                                        <p class="site-footer__copyright-text">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?>.
                                            All rights reserved.</p>
                                    </div>
                                    <div class="site-footer__bottom-text">
                                        <p>
                                            <i class="icon-clock"></i>
                                            <span>Working Hours :</span>
                                        </p>
                                        <h5>Monday - Friday, 08:00 am - 05:00pm</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>

        </div>
        <div class="mobile-nav__wrapper">
            <div class="mobile-nav__overlay mobile-nav__toggler"></div>
            <!-- /.mobile-nav__overlay -->
            <div class="mobile-nav__content">
                <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

                <div class="logo-box">
                    <a href="<?= Yii::$app->request->baseUrl ?>" aria-label="logo image"><img class="foot-logo-img" src="<?= Yii::$app->request->baseUrl ?>/images/logo/footer-logo-bn.png" width="140"
                                                                                              alt="" /></a>
                </div>
                <!-- /.logo-box -->
                <div class="mobile-nav__container"></div>
                <!-- /.mobile-nav__container -->

                <ul class="mobile-nav__contact list-unstyled">
                    <?php if (Yii::$app->user->isGuest): ?>
                        <li><a href="<?= Url::to(['site/login']) ?>">Log In</a></li>
                        <li><a href="<?= Url::to(['site/signup']) ?>">Sign Up</a></li>
                    <?php else: ?>
                        <li class="mobile-nav__account">
                            <div class="mobile-nav__account-card">
                                <span class="mobile-nav__account-avatar"><?= Html::encode($accountInitial) ?></span>
                                <span class="mobile-nav__account-meta">
                                    <strong><?= Html::encode($accountName) ?></strong>
                                    <small><?= Html::encode($accountMeta) ?></small>
                                </span>
                            </div>
                        </li>
                        <li><?=
                            Html::a(
                                    'Log Out',
                                    ['site/logout'],
                                    ['data-method' => 'post', 'class' => 'logout-link']
                            )
                            ?>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="mailto:chris@melbournewholesale.com.au">info@melbournewholesale.com.au</a>
                    </li>
                    <li>
                        <a href="tel:+61 (03) 9681 9928">(03) 9681 9928</a>
                    </li>
                </ul><!-- /.mobile-nav__contact -->
                <div class="mobile-nav__top">
                    <div class="mobile-nav__social">
                        <a href="#" class="fab fa-twitter"></a>
                        <a href="#" class="fab fa-facebook-square"></a>
                        <a href="#" class="fab fa-pinterest-p"></a>
                        <a href="#" class="fab fa-instagram"></a>
                    </div><!-- /.mobile-nav__social -->
                </div><!-- /.mobile-nav__top -->



            </div>
            <!-- /.mobile-nav__content -->
        </div>
        <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
            <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
            <span class="scroll-to-top__text"> Back to Top</span>
        </a>
       
        <?php $this->endBody() ?>
         <script>
        $(".searchdd").select2({
    width: 'resolve' // need to override the changed default
}); </script>
    </body>
</html>
<?php
$this->endPage();
