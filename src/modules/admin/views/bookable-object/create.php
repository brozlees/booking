<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BookableObject $model */

$this->title = 'Create Bookable Object';
$this->params['breadcrumbs'][] = ['label' => 'Bookable Objects', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bookable-object-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
