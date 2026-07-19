<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\LocationCourses */
/* @var $form yii\widgets\ActiveForm */
/* @var $locations array */

?>

<div class="location-courses-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'location_id')->dropDownList($locations, ['prompt' => 'Select Location']) ?>
    <?= $form->field($model, 'course_name')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'course_details')->textarea(['rows' => 6, 'placeholder' => "Enter each bullet point on a new line"]) ?>
    <?= $form->field($model, 'sort_order')->textInput(['type' => 'number']) ?>


    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', [
            'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>