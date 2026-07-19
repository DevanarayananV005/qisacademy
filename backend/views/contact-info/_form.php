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
    <?= $form->field($model, 'title1')->textInput(['maxlength' => true]) ?>
    </div>
     
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title2')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title3')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_title1')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_title2')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sub_title')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title4')->textInput(['maxlength' => true]) ?>
    </div> </div>
    <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'main_title3')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sub_title2')->textInput(['maxlength' => true]) ?>
    </div>
    
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'phone1')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'phone2')->textInput(['maxlength' => true]) ?>
    </div> 
   
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'footer_no')->textInput(['maxlength' => true]) ?>
    </div> 
      <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'phone3')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-4 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'whatsapp_no')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'address')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image')->fileInput(['maxlength' => true])->hint('Diamension : 530 * 650') ?>
    <?php
            if ($model->image != '' && $model->id != "") {
                $image = explode(',', $model->image);
                if (!empty($image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/contact/image' . $id . '.' . $model->image . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div>
    <!-- <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'icon')->fileInput(['maxlength' => true]) ?>
    <?php
            if ($model->icon != '' && $model->id != "") {
                $icon = explode(',', $model->icon);
                if (!empty($icon)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/contact/icon' . $id . '.' . $model->icon . '?' . rand() . '"/>';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
    </div> -->
   <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true]) ?>
    </div> 
    </div>
<div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'facebook_link')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'twitter_link')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'instagram_link')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'youtube_link')->textInput(['maxlength' => true]) ?>
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'linkedin_link')->textInput(['maxlength' => true]) ?>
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
