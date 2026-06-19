<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var backend\models\Enquiry $model */
$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Enquiries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
$data = $carDetails[0];
?>
<div class="enquiry-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?=
        Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ])
        ?>
    </p>


    <div class="listing-single__bottom">
        <div class="row">
            <div class="col-xl-12 col-lg-12 mt-4 mb-4">
                <div class="listing-single__bottom-left">
                    <div class="listing-single__car-overview">
                        <h3 class="listing-single__car-overview-title">Car Overview</h3>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr>
                                        <th>Body</th>
                                        <td><?= $data['Body'] ?></td>
                                        <th>Mileage</th>
                                        <td><?= $data['KM'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Engine Capacity</th>
                                        <td><?= $data['Litres'] ?> Litres</td>
                                        <th>VIN</th>
                                        <td><?= $data['VIN'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Fuel Type</th>
                                        <td><?= $data['Fuel'] ?></td>
                                        <th>Year</th>
                                        <td><?= date("F", mktime(0, 0, 0, $data['BuildMth'], 10)) . ', ' . $data['BuildYr'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Transmission</th>
                                        <td><?= $data['Transmission'] ?></td>
                                        <th>Drive Type</th>
                                        <td><?= $data['Drive'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Condition</th>
                                        <td><?= $data['Condition'] ?></td>
                                        <th>Engine No.</th>
                                        <td><?= $data['EngineNo'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Doors</th>
                                        <td><?= $data['Doors'] ?> Doors</td>
                                        <th>Exterior Color</th>
                                        <td><?= $data['Ext_Colour'] ?></td>
                                    </tr>
                                    <tr>
                                        <th>Internal Color</th>
                                        <td><?= $data['Int_Colour'] ?></td>
                                        <th>Seats</th>
                                        <td><?= $data['Seats'] ?> Seats</td>
                                    </tr>
                                    <tr>
                                        <th>Make</th>
                                        <td><?= $data['Make'] ?></td>
                                        <th>Model</th>
                                        <td><?= $data['Model'] ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="listing-single__description mt-4">
                        <h3 class="listing-single__description-title">Description</h3>
                        <p class="listing-single__description-text-1"><?= $data['Description'] ?></p>
                    </div>
                    <div class="listing-single__description mt-4">
                        <h3 class="listing-single__description-title">Email Info</h3>
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Messages</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?= $model->name ?></td>
                                    <td><?= $model->email ?></td>
                                    <td><?= $model->mobile ?></td>
                                    <td><?= $model->message ?></td>
                                </tr>
                                <!-- Add more rows here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php if (isset($data['CarPics']) && !empty($data['CarPics'])) { ?>
        <div class="col-xl-8 col-lg-8 mt-4 mb-4">
            <div class="row">
                <div id="carCarousel" class="carousel slide mt-5" data-bs-ride="carousel" data-bs-interval="3000">
                    <div class="carousel-inner">
    <?php for ($i = 0; $i < count($data['CarPics']); $i++) { ?>
                            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                <img src="<?= $data['CarPics'][$i] ?>" class="d-block w-100" alt="Car <?= $i + 1 ?>">
                            </div>
    <?php } ?>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>


            </div>
        </div>
<?php } ?>

</div>