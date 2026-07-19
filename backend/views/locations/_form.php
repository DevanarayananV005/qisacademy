<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\Locations */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="locations-form form-inline">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="row">

        <!-- Location -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'location')->textInput(['maxlength' => true]) ?>
        </div>

        <!-- Address -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'address')->textInput(['maxlength' => true]) ?>
        </div>

        <!-- Phone -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'phone')->textInput(['maxlength' => true]) ?>
        </div>

        <!-- Email -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
        </div>

        <!-- Map Link -->
        <div class='col-md-12 col-sm-12 col-xs-12 left_padd'>
            <?= $form->field($model, 'map_link')->textInput(['maxlength' => true, 'placeholder' => 'Paste Google Map link here']) ?>
        </div>

        <!-- Overview -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
             <?= $form->field($model, 'overview')->widget(\dosamigos\ckeditor\CKEditor::className(), [
                'options' => ['rows' => 6],
                'preset' => 'custom'
            ]) ?>
        </div>

        <!-- Why Choose -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'why_choose')->widget(\dosamigos\ckeditor\CKEditor::className(), [
                'options' => ['rows' => 6],
                'preset' => 'custom'
            ]) ?>
        </div>

        <!-- Why Choose Image -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'why_choose_image')->fileInput()->hint('Dimension: 640x430') ?>
            <?php
            if ($model->why_choose_image != '' && $model->id != "") {
                echo '<img width="75" style="border: 2px solid #d2d2d2;margin-top:10px;" src="' . Yii::$app->homeUrl . '../images/locations/' . $model->id . '.' . $model->why_choose_image . '?' . rand() . '" />';
            }
            ?>
        </div>

        <!-- Curriculum Snapshot -->
        <div class='col-md-12 col-sm-12 col-xs-12 left_padd'>
            <?= $form->field($model, 'curriculum_snapshot')->textarea(['rows' => 6]) ?>
        </div>

    </div>

    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12'>
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', [
                    'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-block btn-success btn-sm',
                    'style' => 'float:right;'
                ]) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
