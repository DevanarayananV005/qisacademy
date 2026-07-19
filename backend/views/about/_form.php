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
    <?= $form->field($model, 'heading1')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'heading2')->textInput(['maxlength' => true]) ?>
    </div>
        <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'specialise_points')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
        <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'join_qis_points')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'heading2_subtitle')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'phone_title')->textInput(['maxlength' => true]) ?>
    </div>
    </div>
    <div class="row">
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sub_title1')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'image1')->fileInput()->hint('Dimensions : 1920 * 1215') ?>
            <?php
            if ($model->image1 != '' && $model->id != "") {
                $image1 = explode(',', $model->image1);
                if (!empty($image1)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/about/image1' . $id . '.' . $model->image1 . '?' . rand() . '" target="_blank" />';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
        </div>
        <div class='col-md-4 col-sm-4 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'description')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_title1')->textInput(['maxlength' => true]) ?>
    </div>
     <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle3')->textInput(['maxlength' => true]) ?>
    </div> 
    </div>
    <div class="row">
    <!-- <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title5')->textInput(['maxlength' => true]) ?>
    </div>-->
    
   <!-- <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title6')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle4')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title7')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle5')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title8')->textInput(['maxlength' => true]) ?>
    </div> -->
    <!-- <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle6')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title9')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'subtitle7')->textInput(['maxlength' => true]) ?>
    </div> -->
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'image2')->fileInput()->hint('Dimensions : 609 * 675') ?>
            <?php
            if ($model->image2 != '' && $model->id != "") {
                $image2 = explode(',', $model->image2);
                if (!empty($image2)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/about/image2' . $id . '.' . $model->image1 . '?' . rand() . '" target="_blank" />';
                }
                ?>  
                <br>
                <br>
            <?php }
            ?>
        </div>
         <div class='col-md-6 col-sm-4 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt2')->textInput(['maxlength' => true]) ?>
    </div>
    <!--<div class='col-md-6 col-sm-6 col-xs-12 left_padd'>-->
    <!--<?= $form->field($model, 'sub_title2')->textInput(['maxlength' => true]) ?>-->
    <!--</div>-->
            </div> <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title1')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title1_count')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title2')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title2_count')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title3')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title3_count')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title4')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title4_count')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_title2')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sub_title3')->textInput(['maxlength' => true]) ?>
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
