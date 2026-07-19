<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\LocationCourses */

$this->title = 'Update Location Course: ' . $model->course_name;
$this->params['breadcrumbs'][] = ['label' => 'Location Courses', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-courses-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'locations' => $locations, // <- pass locations here!
    ]) ?>


</div>