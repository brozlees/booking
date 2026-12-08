<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PageCategory $model */

$this->title = 'Update Page Category: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Page Categories', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="page-category-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
