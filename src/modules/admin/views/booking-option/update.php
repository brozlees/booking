<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BookingOption $model */

$this->title = 'Update Booking Option: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Booking Options', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="booking-option-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
