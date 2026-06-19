<?php

$params = array_merge(
        require __DIR__ . '/../../common/config/params.php',
        require __DIR__ . '/../../common/config/params-local.php',
        require __DIR__ . '/params.php',
        require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'modules' => [
        'debug' => [
            'class' => 'yii\debug\Module',
            'allowedIPs' => ['*'], // Add your IP here
        ],
    ],
    'components' => [
        'request' => [
            'class' => 'common\components\Request',
            'web' => '/frontend/web',
            'csrfParam' => '_csrf-frontend',
            'cookieValidationKey' => 'budfBGrPSY2eha31F7gh',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
            'savePath' => '@frontend/runtime/sessions',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                // 🔥 VIN car details (ROOT)
                '<vin:[A-HJ-NPR-Z0-9]{11,17}>' => 'site/car-details',
                // 🔥 VIN PDF download
                'pdf/<vin:[A-HJ-NPR-Z0-9]{11,17}>' => 'site/download-car-pdf',
                // Standard pages
                '<action:(about|contact|signup|login|logout|car-listing|index|services|booking|maintenance)>' => 'site/<action>',
                // AJAX
                'ajax/filter' => 'site/ajax-filter',
            ],
        ],
    ],
    'params' => $params,
];
