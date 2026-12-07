<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\TrainingToolsCategory;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingToolsCategory */
?>

<div class="training-tools-category-form">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true])->hint('Shown as the tab title, e.g. "Python".') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'icon')->textInput(['maxlength' => true])->hint('Font Awesome class, e.g. "fa fa-brain" or "fab fa-python".') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number'])->hint('Lower numbers appear first.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(TrainingToolsCategory::statusLabels()) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-success', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
