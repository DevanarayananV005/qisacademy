<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;
use kartik\select2\Select2;

/* @var $this yii\web\View */
/* @var $model common\models\Slider */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="slider-form form-inline">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?php
            $data = \yii\helpers\ArrayHelper::map(\common\models\WhatYouLearn::find()->where(['status' => 1])->all(), 'id', 'title');
            echo $form->field($model, 'what_you_learn')->widget(Select2::classname(), [
                'data' => $data,
                'language' => 'en',
                'options' => ['placeholder' => 'Select What You Learn'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sub_points')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'status')->dropDownList(['1' => 'Enabled', '0' => 'Disabled']) ?> 
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sort_order')->textInput() ?>
    </div>
    </div>
    <!-- <?= $form->field($model, 'CB')->textInput() ?>

    <?= $form->field($model, 'UB')->textInput() ?>

    <?= $form->field($model, 'DOC')->textInput() ?>

    <?= $form->field($model, 'DOU')->textInput() ?> -->

    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12'>
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-block btn-success btn-sm', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
