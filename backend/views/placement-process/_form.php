<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model common\models\Slider */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="slider-form form-inline">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon')->fileInput(['maxlength' => true])->hint('Diamension : 56 * 58') ?>
    <?php
            if ($model->icon != '' && $model->id != "") {
                $icon = explode(',', $model->icon);
                if (!empty($icon)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/placement-process/icon' . $id . '.' . $model->icon . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div> 
     <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'description')->textInput(['maxlength' => true]) ?>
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
