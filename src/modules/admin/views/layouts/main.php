<?php

/** @var \yii\web\View $this */
/** @var string $content */

use yii\helpers\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> — Bookora Admin</title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<?php
NavBar::begin([
    'brandLabel' => 'Bookora Admin',
    'brandUrl' => ['/admin/default/index'],
    'options' => ['class' => 'navbar navbar-expand-lg navbar-dark bg-dark'],
]);
echo Nav::widget([
    'options' => ['class' => 'navbar-nav me-auto'],
    'items' => [
        ['label' => 'Объекты', 'url' => ['/admin/object/index']],
        ['label' => 'Корпуса', 'url' => ['/admin/building/index']],
        ['label' => 'Категории', 'url' => ['/admin/category/index']],
        ['label' => 'Модели', 'url' => ['/admin/bookable/index']],
        ['label' => 'Сезоны', 'url' => ['/admin/season/index']],
        ['label' => 'Периоды', 'url' => ['/admin/period/index']],
        ['label' => 'Клиенты', 'url' => ['/admin/client/index']],
        ['label' => 'Брони', 'url' => ['/admin/booking/index']],
        ['label' => 'Страницы', 'url' => ['/admin/page/index']],
        ['label' => 'Услуги', 'url' => ['/admin/service/index']],
    ],
]);
NavBar::end();
?>
<div class="container-fluid py-3">
    <?= $content ?>
</div>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>