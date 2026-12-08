<?php

use app\models\BookingItem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Booking Items';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="booking-item-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Booking Item', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'booking_id',
            'model_id',
            'date_from',
            'date_to',
            //'time_from',
            //'time_to',
            //'quantity',
            //'price',
            //'total',
            //'created_at',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, BookingItem $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
