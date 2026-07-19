<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $courses common\models\LocationCourses[] */

$this->title = 'Location Courses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-courses-index">

    <p>
        <?= Html::a('Create Course', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Location</th>
            <th>Title</th>
            <th>Sort Order</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($courses as $index => $course): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= Html::encode($course->location->location) ?></td>
                <td><?= Html::encode($course->course_name) ?></td>
                <td><?= Html::encode($course->sort_order) ?></td>
                <td>
                    <?= Html::a('Update', ['update', 'id' => $course->id], ['class' => 'btn btn-primary btn-sm']) ?>
                    <?= Html::a('Delete', ['delete', 'id' => $course->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>


</div>
