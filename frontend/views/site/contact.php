<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Contact Us | Melbourne Wholesale';
$this->params['bodyPage'] = 'contact';
$this->params['seo'] = [
    'description' => 'Contact Melbourne Wholesale for car enquiries, listing support, pricing questions, and appointment help.',
    'keywords' => 'contact Melbourne Wholesale, car sales contact, vehicle enquiry, car listing support',
    'ogImage' => Yii::getAlias('@web') . '/images/backgrounds/wholesale-cars-page-header.jpg',
];
?>

<section class="page-header">
    <div class="page-header__bg" style="background-image: url(<?= Yii::$app->request->baseUrl ?>/images/backgrounds/wholesale-cars-page-header.jpg);">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2>Contact Us</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="<?= Yii::$app->homeUrl ?>">Home</a></li>
                    <li><span class="icon-arrow-left"></span></li>
                    <li>Contact</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="contact-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-5 col-lg-5">
                <div class="contact-page__left">
                    <ul class="contact-page__list list-unstyled">
                        <li>
                            <div class="icon">
                                <span class="icon-call-2"></span>
                            </div>
                            <div class="content">
                                <span>Any Questions? Call us</span>
                                <p><a href="tel:+610396819928">(03) 9681 9928</a></p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-email"></span>
                            </div>
                            <div class="content">
                                <span>Any Questions? Email us</span>
                                <p><a href="mailto:info@melbournewholesale.com.au">info@melbournewholesale.com.au</a></p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <span class="icon-location"></span>
                            </div>
                            <div class="content">
                                <span>Unit 3/365 Plummer Street</span>
                                <p>Port Melbourne, VIC 3207</p>
                            </div>
                        </li>
                    </ul>
                    <h3 class="contact-page__ratting-title">Customer Ratings</h3>
                    <div class="contact-page__ratting">
                        <span class="icon-star"></span>
                        <span class="icon-star"></span>
                        <span class="icon-star"></span>
                        <span class="icon-star"></span>
                        <span class="icon-star"></span>
                    </div>
                    <h3 class="contact-page__rate">4.8 / 5.0</h3>
                    <p class="contact-page__rate-text">Trusted by Melbourne vehicle buyers and sellers.</p>
                </div>
            </div>
            <div class="col-xl-7 col-lg-7">
                <div class="contact-page__right">
                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">Need Any Help?</span>
                        </div>
                        <h2 class="section-title__title section-title__title-custom title-animation">Get in Touch With Us</h2>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'contact-form',
                        'options' => ['class' => 'contact-page__form', 'novalidate' => true],
                        'fieldConfig' => [
                            'template' => "{input}\n{error}",
                            'errorOptions' => ['class' => 'invalid-feedback d-block'],
                        ],
                    ]); ?>
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'first_name')->textInput(['placeholder' => 'First Name']) ?>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'last_name')->textInput(['placeholder' => 'Last Name']) ?>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'phone')->textInput(['placeholder' => 'Phone']) ?>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'email')->input('email', ['placeholder' => 'Email Address']) ?>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'subject')->textInput(['placeholder' => 'Subject']) ?>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6">
                            <div class="contact-page__input-box">
                                <?= $form->field($model, 'website')->textInput(['placeholder' => 'Website']) ?>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="contact-page__input-box text-message-box">
                                <?= $form->field($model, 'body')->textarea(['placeholder' => 'Message']) ?>
                            </div>
                            <div class="contact-page__btn-box">
                                <?= Html::submitButton('Send Message <span class="icon-paper-plan"></span>', [
                                    'class' => 'thm-btn contact-page__btn',
                                    'encode' => false,
                                ]) ?>
                            </div>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>
                    <div class="result"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="google-map-two">
    <iframe
        src="https://www.google.com/maps?q=Unit%203%2F365%20Plummer%20Street%2C%20Port%20Melbourne%2C%20VIC%203207&output=embed"
        class="google-map__two"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen></iframe>
</section>
