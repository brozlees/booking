<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\PageCategory $model */

$this->title = 'Create Page Category';
$this->params['breadcrumbs'][] = ['label' => 'Page Categories', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-category-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
