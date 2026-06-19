<?php
/** @var backend\models\CarInfo $model */
use yii\helpers\Html;

function renderField($label, $value) {
    if (empty($value)) return '';
    return "<tr>
        <th>{$label}</th>
        <td>" . Html::encode($value) . "</td>
    </tr>";
}
$images = json_decode($model->Images, true);
$mainImage = is_array($images) && !empty($images)
    ? $images[0]
    : 'https://melbournewholesale.au/images/logo/product-img-bn.png';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= Html::encode($model->CompYr . ' ' . $model->Make . ' ' . $model->Model) ?> | Vehicle Details</title>
<style>
body {
    font-family: DejaVu Sans, sans-serif;
    margin: 0;
    color: #333;
    font-size: 12px;
    line-height: 1.5;
}
.header {
    text-align: center;
    background: linear-gradient(90deg, #f50202, #b80000);
    color: #fff;
    padding: 20px 10px;
}
.header img {
    height: 45px;
    display: block;
    margin: 0 auto 10px;
}
.header h1 {
    font-size: 22px;
    margin: 5px 0;
}
.header p {
    font-size: 13px;
    margin: 0;
}
.highlight-bar {
    height: 5px;
    background: #f50202;
    border-bottom: 3px solid #b80000;
}
.section {
    margin: 20px 30px;
}
.section h2 {
    background: #f50202;
    color: #fff;
    padding: 8px 10px;
    font-size: 14px;
    border-radius: 6px 6px 0 0;
}
.table-container {
    border: 1px solid #ddd;
    border-radius: 0 0 6px 6px;
    overflow: hidden;
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 8px 10px;
    border-bottom: 1px solid #eee;
}
th {
    background: #fafafa;
    width: 35%;
    text-align: left;
    font-weight: 600;
    color: #222;
}
tr:nth-child(even) td {
    background: #fcfcfc;
}
tr:last-child th, tr:last-child td {
    border-bottom: none;
}
.info-box {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 10px 14px;
    margin-top: 10px;
    background: #fafafa;
}
.footer {
    text-align: center;
    font-size: 10px;
    color: #777;
    margin-top: 40px;
    padding: 10px 0;
    border-top: 1px solid #ccc;
}
.header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
    border-bottom: 3px solid #f50202;
    padding: 15px 25px;
}
.header-left {
    background: #fff;
    padding: 10px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.header-left img {
    height: 45px;
    width: auto;
}
.header-right {
    flex: 1;
    text-align: right;
    padding-left: 20px;
}
.header-right h1 {
    margin: 0;
    font-size: 22px;
    color: #111;
}
.header-right .variant {
    font-size: 13px;
    color: #666;
    margin: 4px 0 8px;
}
.quick-info {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    flex-wrap: wrap;
}
.quick-info div {
    background: #f9f9f9;
    border: 1px solid #eee;
    border-radius: 6px;
    padding: 4px 10px;
    font-size: 12px;
    color: #333;
}
.brand-bar {
    height: 6px;
    background: linear-gradient(90deg, #f50202, #b00000);
}
.header-cc {
    color: #000000;
}
</style>
</head>
<body>

<div class="header">
    <div class="header-left">
        <img src="https://melbournewholesale.au/images/logo/logo-bn.png" height="100px" width="250px" alt="Melbourne Wholesale">
        <h1 class="header-cc"><?= Html::encode($model->CompYr . ' ' . $model->Make . ' ' . $model->Model) ?></h1>
        <h5 class="variant header-cc"><?= Html::encode($model->Variant ?: 'Vehicle Information') ?></h5>
    </div>
</div>
<div class="brand-bar"></div>
<div class="main-image">
  <img src="<?= Html::encode($mainImage) ?>" alt="Vehicle Image">
</div>
<div class="highlight-bar"></div>

<div class="section">
    <h2>Technical Specifications</h2>
    <div class="table-container">
        <table>
            <?= renderField('Make', $model->Make) ?>
            <?= renderField('Model', $model->Model) ?>
            <?= renderField('Variant', $model->Variant) ?>
            <?= renderField('Body', $model->Body) ?>
            <?= renderField('Build Month', $model->BuildMth) ?>
            <?= renderField('Build Year', $model->BuildYr) ?>
            <?= renderField('Fuel Type', $model->Fuel) ?>
            <?= renderField('Transmission', $model->Transmission) ?>
            <?= renderField('Drive Type', $model->Drive) ?>
            <?= renderField('Cylinders', $model->Cylinders) ?>
            <?= renderField('Engine Number', $model->EngineNo) ?>
            <?= renderField('VIN', $model->VIN) ?>
            <?= renderField('Registration', $model->Registration) ?>
            <?= renderField('Reconditioning', $model->ReconditioningTxt ?: $model->Reconditioning) ?>
            <?= renderField('Service History', $model->ServiceHistory) ?>
            <?= renderField('Spare Key', $model->SpareKey) ?>
            <?= renderField('CID', $model->CID) ?>
            <?= renderField('Doors', $model->Doors) ?>
            <?= renderField('Seats', $model->Seats) ?>
            <?= renderField('Engine Capacity (Litres)', $model->Litres) ?>
            <?= renderField('KM', $model->KM) ?>
            <?= renderField('Ext. Colour', $model->Ext_Colour) ?>
            <?= renderField('Int. Colour', $model->Int_Colour) ?>
            <?= renderField('Series', $model->Series) ?>
            <?= renderField('MY', $model->MY) ?>
            <?= renderField('Traded', $model->Traded) ?>
            <?= renderField('Entry Date', date('d M, Y', strtotime($model->EntryDate))) ?>
            <?= renderField('Reg Expiry', date('d M, Y', strtotime($model->RegExpiry))) ?>
            <?= renderField('Conditions', $model->Conditions) ?>
            
            <?= renderField('Compliance Month', $model->CompMth) ?>
            <?= renderField('Compliance Year', $model->CompYr) ?>
            <?= renderField('Status', $model->status) ?>
            
        </table>
    </div>
</div>

<?php if (!empty($model->Description)): ?>
<div class="section">
    <h2>Description</h2>
    <div class="info-box">
        <?= nl2br(Html::encode($model->Description)) ?>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($model->Notes)): ?>
<div class="section">
    <h2>Notes</h2>
    <div class="info-box">
        <?= nl2br(Html::encode($model->Notes)) ?>
    </div>
</div>
<?php endif; ?>



<div class="footer">
    <p>Generated on <?= date('d M Y, H:i') ?> | Melbourne Wholesale Car Dealership</p>
    <p>© <?= date('Y') ?> Melbourne Wholesale. All Rights Reserved.</p>
</div>

</body>
</html>
