<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AppAsset extends AssetBundle {

    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        'css/bootstrap.min.css',
        'css/animate.min.css',
        'css/custom-animate.css',
        'css/swiper.min.css',
        'css/font-awesome-all.css',
        'css/jarallax.css',
        'css/jquery.magnific-popup.css',
        'css/flaticon.css',
        'css/owl.carousel.min.css',
        'css/owl.theme.default.min.css',
        //'css/nice-select.css',
        'css/jquery-ui.css',
        'css/aos.css',
        'css/module-css/slider.css?v=20260519-banner-red-subtitle',
        'css/module-css/footer.css',
        'css/module-css/like-us.css',
        'css/module-css/car-brands.css',
        'css/module-css/enjoy.css',
        'css/module-css/check-out.css',
        'css/module-css/registration.css',
        'css/module-css/team.css',
        'css/module-css/video.css',
        'css/module-css/testimonials.css',
        'css/module-css/blog.css',
        'css/module-css/gallery.css',
        'css/module-css/page-header.css?v=20260519-page-title-fonts-2',
        'css/module-css/about.css',
        'css/module-css/top-notch.css?v=20260519-top-notch-subtitle-red-shadow',
        'css/module-css/luxury-car.css?v=20260518-make-showcase-atlas-red',
        'css/module-css/contact.css',
        'css/module-css/faq.css?v=20260518-about-faq-align',
        'css/style.css?v=20260520-mobile-service-cards',
        'css/responsive.css?v=20260520-mobile-service-cards',
        'css/color-2.css?v=20260518-red-theme',
        'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css',
        'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css',
        'https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css'
    ];
    public $js = [
        //'js/jquery-3.6.0.min.js',
        'js/bootstrap.bundle.min.js',
        'js/jarallax.min.js',
        'js/jquery.ajaxchimp.min.js',
        'js/jquery.appear.min.js',
        'js/swiper.min.js',
        'js/jquery.circle-progress.min.js',
        'js/jquery.magnific-popup.min.js',
        'js/jquery.validate.min.js',
        'js/wNumb.min.js',
        'js/wow.js',
        'js/owl.carousel.min.js',
        'js/jquery-ui.js',
        //'js/jquery.nice-select.min.js',
        'js/jquery-sidebar-content.js',
        'js/gsap/gsap.js',
        'js/gsap/ScrollTrigger.js',
        'js/gsap/SplitText.js',
        'js/aos.js',
        'js/script.js',
        'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
        'https://cdn.jsdelivr.net/npm/@yaireo/tagify'
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}
