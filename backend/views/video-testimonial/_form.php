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
            <?= $form->field($model, 'thumb_image')->fileInput()->hint('Dimensions : 770 * 493') ?>
            <?php
            if ($model->thumb_image != '' && $model->id != "") {
                $image = explode(',', $model->thumb_image);
                if (!empty($image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/video-testimonial/thumb_image' . $id . '.' . $model->thumb_image . '?' . rand() . '"  />';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
        </div>
        
          <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
           <?= $form->field($model, 'image_alt_text')->textInput() ?> 
        </div>
         <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
           <?= $form->field($model, 'small_description')->textarea(['rows'=>6]) ?> 
        </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
           <?= $form->field($model, 'video_link')->textarea(['rows'=>6]) ?> 
        </div>
          <div class='col-md-12 col-sm-12 col-xs-12 left_padd'>
    <?= $form->field($model, 'description')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
           <?= $form->field($model, 'sort_order')->textInput() ?> 
        </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
           <?= $form->field($model, 'status')->dropDownList(['1' => 'Enabled', '0' => 'Disabled']) ?>
        </div>
    </div>
    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12'>
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-block btn-success btn-sm', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
