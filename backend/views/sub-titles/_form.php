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
            <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'our_course_title')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'cources_subtitle')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'testimonial_sub_title')->textInput(['maxlength' => true]) ?>
    </div>
    <!--<div class='col-md-4 col-sm-6 col-xs-12 left_padd'>-->
    <!--<?= $form->field($model, 'lilo_subtitle')->textInput(['maxlength' => true]) ?>-->
    <!--</div>-->
    
    
    <!--<div class='col-md-4 col-sm-6 col-xs-12 left_padd'>-->
            <!--<?= $form->field($model, 'lilo_image')->fileInput() ?>-->
           <!-- <?php
            if ($model->lilo_image != '' && $model->id != "") {
                $lilo_image = explode(',', $model->lilo_image);
                if (!empty($lilo_image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/lilo_images/lilo_image' . $id . '.' . $model->lilo_image . '?' . rand() . '"  />';
                }
                ?> -->
                <!--<br>-->
                <!--<br>-->
           <!--  <?php }
            ?> -->
        </div>
        
    <!--     <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>-->
    <!--<?= $form->field($model, 'lilo_image_alt')->textInput(['maxlength' => true]) ?>-->
    <!--</div>-->
        
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'faq_image')->fileInput()->hint('Diamension 400 * 533') ?>
            <?php
            if ($model->faq_image != '' && $model->id != "") {
                $faq_image = explode(',', $model->faq_image);
                if (!empty($faq_image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/faq_images/faq_image' . $id . '.' . $model->faq_image . '?' . rand() . '"  />';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
        </div>
            <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'faq_image_alt')->textInput(['maxlength' => true]) ?>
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
