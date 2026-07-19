<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\CourseRegistration */

$this->title = 'Create Course Registration';
$this->params['breadcrumbs'][] = ['label' => 'Course Registrations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="course-registration-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
