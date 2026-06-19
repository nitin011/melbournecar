<?php
namespace common\helpers;

use Yii;
use yii\console\Application as ConsoleApp;
use yii\console\Controller;
use ReflectionClass;

class ConsoleHelper
{
    public static function runCommand($route, $params = [])
    {
        // Save current app instance
        $oldApp = Yii::$app;

        // Create console application
        $config = require Yii::getAlias('@console/config/main.php');
        $config['id'] = 'console-app';
        $config['basePath'] = Yii::getAlias('@console');

        $consoleApp = new ConsoleApp($config);
        Yii::$app = $consoleApp;

        // Filter out invalid params
        $routeParts = explode('/', $route);
        $controllerID = $routeParts[0] ?? '';
        $actionID = $routeParts[1] ?? 'index';

        $controller = $consoleApp->createController($route)[0] ?? null;

        if ($controller instanceof Controller) {
            // Get allowed options from controller
            $allowedOptions = $controller->options($actionID);

            // Keep only matching keys
            $params = array_intersect_key($params, array_flip($allowedOptions));
        } else {
            // If controller not found, pass no params
            $params = [];
        }

        // Run the command
        ob_start();
        Yii::$app->runAction($route, $params);
        $output = ob_get_clean();

        // Restore old app instance
        Yii::$app = $oldApp;

        return $output;
    }
}