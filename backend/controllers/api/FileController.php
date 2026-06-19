<?php

namespace backend\controllers\api;

use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\web\UnauthorizedHttpException;
use backend\models\CarInfo;   // ✅ Import your model

class FileController extends Controller {

    public $enableCsrfValidation = false;

    public function behaviors() {
        return [
            'contentNegotiator' => [
                'class' => \yii\filters\ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
        ];
    }

    /**
     * Simple Bearer token validation
     */
    private function checkAuth() {
        $authHeader = Yii::$app->request->headers->get('Authorization');

        if (!$authHeader || !preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches)) {
            throw new UnauthorizedHttpException('Missing or invalid Authorization header');
        }

        $token = $matches[1];

        // ✅ Replace with your actual token check (DB, config, or JWT)
        $validToken = Yii::$app->params['apiToken'];  // e.g. stored in config/params.php

        if ($token !== $validToken) {
            throw new UnauthorizedHttpException('Invalid token');
        }
    }

    /**
     * POST /api/file/upload
     */
    public function actionUpload() {
        // ✅ Check authorization first
        $this->checkAuth();

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $rawBody = Yii::$app->request->getRawBody();
        $payload = json_decode($rawBody, true);

        if (empty($payload) || empty($payload['car_data']) || !is_array($payload['car_data'])) {
            return [
                'success' => false,
                'message' => 'Invalid JSON format or missing car_data array.',
            ];
        }

        $savedCount = 0;
        $errors = [];
        $transaction = Yii::$app->db->beginTransaction();

        try {
            foreach ($payload['car_data'] as $index => $car) {
                // Skip invalid items
                if (!is_array($car))
                    continue;

                $carModel = new CarInfo();
                
                // Assign fields safely using null coalescing
                $carModel->setAttributes([
                    'Body' => $car['Body'] ?? null,
                    'BuildMth' => $car['BuildMth'] ?? null,
                    'BuildYr' => $car['BuildYr'] ?? null,
                    'Ccy' => $car['Ccy'] ?? null,
                    'CompMth' => $car['CompMth'] ?? null,
                    'CompYr' => $car['CompYr'] ?? null,
                    'Conditions' => $car['Conditions'] ?? null,
                    'Cylinders' => $car['Cylinders'] ?? null,
                    'Images' => json_encode($car['CarPics']) ?? null,
                    'Description' => $car['Description'] ?? null,
                    'Doors' => $car['Doors'] ?? null,
                    'Drive' => $car['Drive'] ?? null,
                    'EngineNo' => $car['EngineNo'] ?? null,
                    'EntryDate' => $car['EntryDate'] ?? null,
                    'Ext_Colour' => $car['Ext_Colour'] ?? null,
                    'FinalPrice' => $car['FinalPrice'] ?? null,
                    'Fuel' => $car['Fuel'] ?? null,
                    'CID' => $car['ID'] ?? null,
                    'Int_Colour' => $car['Int_Colour'] ?? null,
                    'KM' => $car['KM'] ?? null,
                    'Litres' => $car['Litres'] ?? null,
                    'Make' => $car['Make'] ?? null,
                    'Model' => $car['Model'] ?? null,
                    'MY' => $car['MY'] ?? null,
                    'Notes' => $car['Notes'] ?? null,
                    'Reconditioning' => $car['Reconditioning'] ?? null,
                    'ReconditioningTxt' => $car['ReconditioningTxt'] ?? null,
                    'RegExpiry' => $car['RegExpiry'] ?? null,
                    'Registration' => $car['Registration'] ?? null,
                    'Seats' => $car['Seats'] ?? null,
                    'Series' => $car['Series'] ?? null,
                    'ServiceHistory' => $car['ServiceHistory'] ?? null,
                    'SpareKey' => $car['SpareKey'] ?? null,
                    'Traded' => $car['Traded'] ?? null,
                    'Transmission' => $car['Transmission'] ?? null,
                    'URL' => $car['URL'] ?? null,
                    'Variant' => $car['Variant'] ?? null,
                    'VIN' => $car['VIN'] ?? null,
                    'sold_status' => 0,
                    'car_status' => 1,
                    'status' => $car['Status'] ?? null,
                ]);

                if ($carModel->save()) {
                    $savedCount++;
                } else {
                    $errors[$index] = $carModel->getErrors();
                }
            }

            if (empty($errors)) {
                $transaction->commit();
                return [
                    'success' => true,
                    'message' => "Successfully saved {$savedCount} car records.",
                ];
            } else {
                $transaction->rollBack();
                return [
                    'success' => false,
                    'message' => 'Some records failed to save.',
                    'saved_count' => $savedCount,
                    'errors' => $errors,
                ];
            }
        } catch (\Throwable $e) {
            $transaction->rollBack();
            return [
                'success' => false,
                'message' => 'An unexpected error occurred: ' . $e->getMessage(),
            ];
        }
    }
}
