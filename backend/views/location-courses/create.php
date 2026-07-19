<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\LocationCourses */

$this->title = 'Create Location Course';
$this->params['breadcrumbs'][] = ['label' => 'Location Courses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-courses-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'locations' => $locations, // <- pass locations here!
    ]) ?>

</div>