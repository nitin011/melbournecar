<?php

$params = array_merge(
        require __DIR__ . '/../../common/config/params.php',
        require __DIR__ . '/../../common/config/params-local.php',
        require __DIR__ . '/params.php',
        require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'modules' => [],
    'components' => [
        'request' => [
            'class' => 'common\components\Request',
            'web' => '/backend/web',
            'adminUrl' => '/',
            'csrfParam' => '_csrf-backend',
            'cookieValidationKey' => 'CevgSX6Lot35eK6fhKLx',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            // Show full trace stack in debug mode
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                // --- 1️⃣ Default application log (debug + info + warnings + errors)
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning', 'info', 'trace'], // ✅ added info + trace
                    'logFile' => '@runtime/logs/app.log', // ✅ ensures debug output is visible
                    'logVars' => [], // don’t log $_SERVER or $_POST
                ],
                // --- 2️⃣ Optional: SQL query log (super useful)
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['info'],
                    'categories' => ['yii\db\Command::query'], // ✅ log all DB SELECT statements
                    'logFile' => '@runtime/logs/sql.log',
                    'logVars' => [],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '<alias:\w+>' => 'site/<alias>',
                'POST api/car/data' => 'api/file/upload',
            ],
        ],
    ],
    'params' => $params,
];
