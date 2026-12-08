<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\BookableModel $model */

$this->title = 'Create Bookable Model';
$this->params['breadcrumbs'][] = ['label' => 'Bookable Models', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bookable-model-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
