<?php
namespace console\controllers;

use Yii;
use yii\console\Controller;
use common\components\ApiHelper; // adjust if needed

class RefreshCarCacheController extends Controller
{
    /**
     * Run with: php yii refresh-car-cache
     */
    public function actionIndex()
    {
        $actionList = 'https://evalexpert.io/v1/getevallist';
        $actionEval = 'https://evalexpert.io/v1/geteval';
        $targetEmail = 'james@melbournewholesale.com.au';

        $params = ['user' => $targetEmail];

        // Save cache in frontend runtime
        $cacheFile = Yii::getAlias('@frontend/runtime/car_eval_cache.json');

        $evalList = ApiHelper::request($actionList, $params);
        if (!is_array($evalList)) {
            echo "No data received from API.\n";
            return Controller::EXIT_CODE_ERROR;
        }

        $full = [];
        foreach ($evalList as $item) {
            $user = $item['UserEmail'] ?? $targetEmail;
            $id   = $item['ID'] ?? null;

            if (!$id) {
                continue;
            }

            try {
                $resp = ApiHelper::request($actionEval, [
                    'user'   => $user,
                    'evalid' => $id,
                ]);
            } catch (\Throwable $ex) {
                echo "Error fetching eval ID {$id}: " . $ex->getMessage() . "\n";
                $resp = null;
            }

            if ($resp !== null) {
                $full[] = $resp;
            }
        }

        file_put_contents($cacheFile, json_encode($full));
        chmod($cacheFile, 0777);

        echo "Car cache refreshed successfully.\n";
        return Controller::EXIT_CODE_NORMAL;
    }
}