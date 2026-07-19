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
    <?= $form->field($model, 'page_name')->dropDownList(['home' => 'Home Page', 'placement' => 'Placement Page', 'course' => 'Course Page']) ?> 
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?php
            $data = \yii\helpers\ArrayHelper::map(\common\models\Cources::find()->where(['status' => 1])->all(), 'id', 'title');
            echo $form->field($model, 'course')->widget(Select2::classname(), [
                'data' => $data,
                'language' => 'en',
                'options' => ['placeholder' => 'Select Course'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sub_title')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'image')->fileInput()->hint('Diamension : 559 * 487') ?>
            <?php
            if ($model->image != '' && $model->id != "") {
                $image = explode(',', $model->image);
                if (!empty($image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/testimonials/image' . $id . '.' . $model->image . '?' . rand() . '" target="_blank" />';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
        </div>
         <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'description')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom',
		
	]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sort_order')->textInput() ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'status')->dropDownList(['1' => 'Enabled', '0' => 'Disabled']) ?> 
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
