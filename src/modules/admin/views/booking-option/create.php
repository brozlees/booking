<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BookingOption $model */

$this->title = 'Create Booking Option';
$this->params['breadcrumbs'][] = ['label' => 'Booking Options', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="booking-option-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
