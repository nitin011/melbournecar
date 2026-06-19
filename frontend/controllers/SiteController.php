<?php

namespace frontend\controllers;

use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use common\models\Booking;
use common\models\Service;
use common\models\TimeSlot;
use common\components\ApiHelper;
use yii\data\Pagination;
use yii\helpers\Json;
use backend\models\CarInfoSearch;
use backend\models\CarInfo;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use Mpdf\Mpdf;

/**
 * Site controller
 */
class SiteController extends Controller {

    /**
     * {@inheritdoc}
     */
    public function behaviors() {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }
	
//	public function beforeAction($action)
//{
//
//    $currentPath = trim(Yii::$app->request->pathInfo, '/');
//
//    if ($currentPath === '') {
//        return $this->redirect(['site/car-listing']);
//    }
//
//    return parent::beforeAction($action);
//}

    /**
     * {@inheritdoc}
     */
    public function actions() {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex() {

        $this->layout = 'internal';

        $featuredCars = [];
        $makeStats = [];
        $totalActiveCars = 0;
        try {
            $featuredCars = \backend\models\CarInfo::find()
                    ->where(['car_status' => 1])
                    ->orderBy(['id' => SORT_DESC])
                    ->limit(6)
                    ->all();

            $makeStats = \backend\models\CarInfo::find()
                    ->select([
                        'Make',
                        'car_count' => new \yii\db\Expression('COUNT(*)'),
                    ])
                    ->where(['car_status' => 1])
                    ->andWhere(['not', ['Make' => null]])
                    ->andWhere(['<>', 'Make', ''])
                    ->groupBy('Make')
                    ->orderBy(['car_count' => SORT_DESC, 'Make' => SORT_ASC])
                    ->limit(12)
                    ->asArray()
                    ->all();

            $totalActiveCars = (int) \backend\models\CarInfo::find()
                    ->where(['car_status' => 1])
                    ->count();
        } catch (\Throwable $e) {
            Yii::warning($e->getMessage(), __METHOD__);
        }

        return $this->render('index', [
                    'featuredCars' => $featuredCars,
                    'makeStats' => $makeStats,
                    'totalActiveCars' => $totalActiveCars,
        ]);

        $this->layout = 'internal'; // optional, if you have a layout for frontend
        // ✅ Use backend model directly
        $query = \backend\models\CarInfo::find()
                ->where(['car_status' => 1])       // Only active cars
                ->orderBy(['id' => SORT_DESC]);    // Latest first
        // ✅ Setup data provider with pagination
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 3, // Show 9 cars per page
            ],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        // ✅ Dropdown filters (Make / Model / Year / Transmission)
        $makes = \backend\models\CarInfo::find()
                ->select(['Make', 'COUNT(*) AS count'])
                ->where(['car_status' => 1]) // Only active cars
                ->groupBy('Make')
                ->orderBy(['count' => SORT_DESC]) // Most popular first
                ->asArray()
                ->all();

        $models = \backend\models\CarInfo::find()
                ->select('Model')
                ->distinct()
                ->orderBy(['Model' => SORT_ASC])
                ->column();

        $years = \backend\models\CarInfo::find()
                ->select('BuildYr')
                ->distinct()
                ->orderBy(['BuildYr' => SORT_DESC])
                ->column();

        $transmissions = \backend\models\CarInfo::find()
                ->select('Transmission')
                ->distinct()
                ->orderBy(['Transmission' => SORT_ASC])
                ->column();
        return $this->render('index', [
                    'dataProvider' => $dataProvider,
                    'makes' => $makes,
                    'models' => $models,
                    'years' => $years,
                    'transmissions' => $transmissions,
        ]);
    }

    public function actionServices() {
        $this->layout = 'internal';

        return $this->render('services');
    }

    public function actionBooking() {
        $this->layout = 'internal';

        $model = new Booking([
            'pricing_type' => Booking::PRICING_WHOLESALE,
            'service_id' => 1,
            'time_slot_id' => 1,
            'appointment_date' => date('Y-m-d', strtotime('+1 day')),
            'service_preference' => 'Workshop visit',
            'damage_type' => 'Windshield chip',
        ]);

        return $this->render('booking', [
            'model' => $model,
            'services' => Service::defaults(),
            'timeSlots' => TimeSlot::defaults(),
            'paypalClientId' => Yii::$app->params['paypalClientId'] ?? '',
            'paypalCurrency' => Yii::$app->params['paypalCurrency'] ?? 'USD',
            'paypalConfigured' => false,
        ]);
    }

    public function actionBookingSuccess() {
        $this->layout = 'internal';

        return $this->render('booking-success', [
            'booking' => null,
        ]);
    }

    public function actionBookingFailed() {
        $this->layout = 'internal';

        return $this->render('booking-failed', [
            'booking' => null,
        ]);
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin() {

        if (!Yii::$app->user->isGuest) {
            return $this->goHome(); // already logged in
        }

        $this->layout = 'internal';
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
                    'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout() {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact() {
        $this->layout = 'internal';
        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post())) {
            $sent = false;
            if ($model->validate()) {
                try {
                    $sent = $model->sendEmail(Yii::$app->params['adminEmail']);
                } catch (\Throwable $e) {
                    Yii::error($e->getMessage(), __METHOD__);
                }
            }

            if ($sent) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us.');
                return $this->refresh();
            }

            Yii::$app->session->setFlash('error', 'Please check the contact form and try again.');
        }
        return $this->render('contact', [
                    'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout() {
        $this->layout = 'internal';
        return $this->render('about');
    }

    public function actionCarListing() {
        $this->layout = 'internal';

        // TEMPORARY: login requirement disabled so visitors can view car listings.
//        if (Yii::$app->user->isGuest) {
//            return $this->redirect(['site/login']);
//        }

        // Create search model and obtain the dataProvider
        $searchModel = new \backend\models\CarInfoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        // Selected filters to use in cascading dropdowns
        $make = $searchModel->Make;
        $model = $searchModel->Model;
        $year = $searchModel->BuildYr;

        // Fetch dropdown lists (cascading logic)
        $makesQuery = \backend\models\CarInfo::find()
                ->select('Make')->distinct()
                ->where(['car_status' => 1]);
        if ($model)
            $makesQuery->andWhere(['Model' => $model]);
        if ($year)
            $makesQuery->andWhere(['BuildYr' => $year]);
        if ($make)
            $makesQuery->orWhere(['Make' => $make]);
        $makes = $makesQuery->orderBy(['Make' => SORT_ASC])->column();

        $modelsQuery = \backend\models\CarInfo::find()
                ->select('Model')->distinct()
                ->where(['car_status' => 1]);
        if ($make)
            $modelsQuery->andWhere(['Make' => $make]);
        if ($year)
            $modelsQuery->andWhere(['BuildYr' => $year]);
        if ($model)
            $modelsQuery->orWhere(['Model' => $model]);
        $models = $modelsQuery->orderBy(['Model' => SORT_ASC])->column();

        $yearsQuery = \backend\models\CarInfo::find()
                ->select('BuildYr')->distinct()
                ->where(['car_status' => 1]);
        if ($make)
            $yearsQuery->andWhere(['Make' => $make]);
        if ($model)
            $yearsQuery->andWhere(['Model' => $model]);
        if ($year)
            $yearsQuery->orWhere(['BuildYr' => $year]);
        $years = $yearsQuery->orderBy(['BuildYr' => SORT_DESC])->column();

        return $this->render('car-listing', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'pagination' => $dataProvider->pagination,
                    'makes' => $makes,
                    'models' => array_combine($models, $models),
                    'buildYears' => array_combine($years, $years),
        ]);
    }

    public function actionCarDetails($vin) {
        // TEMPORARY: login requirement disabled so visitors can view car details.
//        if (Yii::$app->user->isGuest) {
//            return $this->redirect(['site/login']);
//        }

        $this->layout = 'internal';

        // 🔹 Normalize VIN (IMPORTANT)
        $vin = strtoupper(trim($vin));

        // 🔹 Find car using correct DB column name
        $model = \backend\models\CarInfo::find()
                ->where(['VIN' => $vin, 'car_status' => 1])
                ->one();

        if (!$model) {
            throw new \yii\web\NotFoundHttpException('Car not found.');
        }

        // 🔹 Enquiry Form
        $carModel = new \frontend\models\Enquiry();

        if ($carModel->load(Yii::$app->request->post())) {

            $recaptchaToken = Yii::$app->request->post('recaptcha-token');

            if ($this->validateRecaptcha($recaptchaToken) && $carModel->validate()) {

                $carModel->save(false);

                $data = [
                    'name' => $carModel->name,
                    'mobile' => $carModel->mobile,
                    'email' => $carModel->email,
                    'car_id' => $carModel->car_id,
                    'message' => $carModel->message,
                ];

                if ($carModel->sendEmail(Yii::$app->params['adminEmail'], $data)) {
                    Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond soon.');
                } else {
                    Yii::$app->session->setFlash('error', 'There was an error sending your message.');
                }
            } else {
                Yii::$app->session->setFlash('error', 'reCAPTCHA validation failed. Please try again.');
            }

            return $this->refresh();
        }

        // 🔹 Previous
        $previous = \backend\models\CarInfo::find()
                ->where(['<', 'id', $model->id])
                ->andWhere(['car_status' => 1])
                ->orderBy(['id' => SORT_DESC])
                ->one();

        // 🔹 Next
        $next = \backend\models\CarInfo::find()
                ->where(['>', 'id', $model->id])
                ->andWhere(['car_status' => 1])
                ->orderBy(['id' => SORT_ASC])
                ->one();

        return $this->render('car-details', [
                    'model' => $model,
                    'carModel' => $carModel,
                    'previous' => $previous,
                    'next' => $next,
        ]);
    }

    public function actionDownloadCarPdf($vin) {
        // 🔹 Normalize VIN
        $vin = strtoupper(trim($vin));

        // 🔹 Find car using VIN
        $car = \backend\models\CarInfo::find()
                ->where(['VIN' => $vin, 'car_status' => 1])
                ->one();

        if (!$car) {
            throw new \yii\web\NotFoundHttpException('Car not found');
        }

        // 🔹 Generate PDF using mPDF
        $mpdf = new \Mpdf\Mpdf();

        $html = $this->renderPartial('car-pdf', [
            'model' => $car
        ]);

        // 🔹 Clean filename (avoid spaces/issues)
        $filename = "Vehicle_"
                . preg_replace('/[^A-Za-z0-9]/', '', $car->Make) . "_"
                . preg_replace('/[^A-Za-z0-9]/', '', $car->Model) . "_"
                . $car->VIN . ".pdf";

        $mpdf->WriteHTML($html);

        return $mpdf->Output($filename, \Mpdf\Output\Destination::DOWNLOAD);
    }

    public function actionGetModels($make) {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $models = \backend\models\CarInfo::find()
                ->select('Model')
                ->distinct()
                ->where(['Make' => $make])
                ->orderBy(['Model' => SORT_ASC])
                ->column();

        return array_combine($models, $models);
    }

    public function actionGetYears($make, $model) {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $years = \backend\models\CarInfo::find()
                ->select('BuildYr')
                ->distinct()
                ->where(['Make' => $make, 'Model' => $model])
                ->orderBy(['BuildYr' => SORT_DESC])
                ->column();

        return array_combine($years, $years);
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup() {
        $this->layout = 'internal';
        if (!Yii::$app->user->isGuest) {
            return $this->goHome(); // already logged in
        }

        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->signup()) {
                Yii::$app->session->setFlash('success', 'Thank you for registration. Please check your inbox for verification email.');
                return $this->redirect(['site/login']);
            } else {
                Yii::$app->session->setFlash('error', 'Please check the signup form and try again.');
            }
        }

        return $this->render('signup', [
                    'model' => $model,
        ]);
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset() {
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->goHome();
            }

            Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        }

        return $this->render('requestPasswordResetToken', [
                    'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token) {
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
                    'model' => $model,
        ]);
    }
	
	public function actionMaintenance()
{
    $this->layout = 'maintenance';
    return $this->render('maintenance');
}

    /**
     * Verify email address
     *
     * @param string $token
     * @throws BadRequestHttpException
     * @return yii\web\Response
     */
    public function actionVerifyEmail($token) {
        try {
            $model = new VerifyEmailForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }
        if ($model->verifyEmail()) {

            Yii::$app->session->setFlash('success', 'Your email has been confirmed, Admin will Approve your account soon!');
            return $this->redirect(['site/login']);
        }

        Yii::$app->session->setFlash('error', 'Sorry, we are unable to verify your account with provided token.');
        return $this->redirect(['site/login']);
    }

    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail() {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
        }

        return $this->render('resendVerificationEmail', [
                    'model' => $model
        ]);
    }

//    public function actionFilter() {
//        $model = new EvalFilterForm();
//        $model->load(Yii::$app->request->get());
//
//        $data_eval = [
//            ['Transmission' => 'Manual', 'Make' => 'Toyota', 'Model' => 'Corolla'],
//            ['Transmission' => 'Automatic', 'Make' => 'Honda', 'Model' => 'Civic'],
//            ['Transmission' => 'Manual', 'Make' => 'Honda', 'Model' => 'City'],
//        ];
//
//        $filteredData = array_filter($data_eval, function ($item) use ($model) {
//            if ($model->Transmission && $item['Transmission'] !== $model->Transmission)
//                return false;
//            if ($model->Make && $item['Make'] !== $model->Make)
//                return false;
//            if ($model->Model && $item['Model'] !== $model->Model)
//                return false;
//            return true;
//        });
//
//        return $this->renderPartial('_data', [
//                    'data' => $filteredData,
//        ]);
//    }

    protected function validateRecaptcha($token) {
        $secret = '6LfWBfQrAAAAAKX1ITWErZ2ohl5XEKup_iNoLEC1';  // Your Google secret key here

        $url = 'https://www.google.com/recaptcha/api/siteverify';

        $response = file_get_contents($url . '?secret=' . $secret . '&response=' . $token);

        $responseData = Json::decode($response);

        // Check success and score threshold (usually >= 0.5)
        if ($responseData['success'] && $responseData['score'] >= 0.5) {
            return true;
        }

        return false;
    }

    public static function trim_words($text, $limit = 5) {
        // Break string into words
        $words = explode(' ', $text);

        // If words are more than limit, slice and add "..."
        if (count($words) > $limit) {
            $text = implode(' ', array_slice($words, 0, $limit));
        }

        return $text;
    }

    public function actionAjaxFilter() {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $make = Yii::$app->request->post('make');
        $model = Yii::$app->request->post('model');
        $year = Yii::$app->request->post('year');

        /*         * ********** MAKES *********** */
        $makesQuery = CarInfo::find()
                ->select('Make')
                ->distinct()
                ->where(['car_status' => 1]);

        if ($model) {
            $makesQuery->andWhere(['Model' => $model]);
        }
        if ($year) {
            $makesQuery->andWhere(['BuildYr' => $year]);
        }
        if ($make) {
            $makesQuery->orWhere(['Make' => $make]);
        }

        $makes = $makesQuery
                ->orderBy(['Make' => SORT_ASC])
                ->column();

        /*         * ********** MODELS *********** */
        $modelsQuery = CarInfo::find()
                ->select('Model')
                ->distinct()
                ->where(['car_status' => 1]);

        if ($make) {
            $modelsQuery->andWhere(['Make' => $make]);
        }
        if ($year) {
            $modelsQuery->andWhere(['BuildYr' => $year]);
        }
        if ($model) {
            $modelsQuery->orWhere(['Model' => $model]);
        }

        $models = $modelsQuery
                ->orderBy(['Model' => SORT_ASC])
                ->column();

        /*         * ********** YEARS *********** */
        $yearsQuery = CarInfo::find()
                ->select('BuildYr')
                ->distinct()
                ->where(['car_status' => 1]);

        if ($make) {
            $yearsQuery->andWhere(['Make' => $make]);
        }
        if ($model) {
            $yearsQuery->andWhere(['Model' => $model]);
        }
        if ($year) {
            $yearsQuery->orWhere(['BuildYr' => $year]);
        }

        $years = $yearsQuery
                ->orderBy(['BuildYr' => SORT_DESC])
                ->column();

        return [
            'makes' => $makes,
            'models' => $models,
            'years' => $years
        ];
    }
}
