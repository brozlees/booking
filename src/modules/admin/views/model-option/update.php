<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\ModelOption $model */

$this->title = 'Update Model Option: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Model Options', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="model-option-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
