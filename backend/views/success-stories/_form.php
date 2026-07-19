<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;
/* @var $this yii\web\View */
/* @var $model common\models\SuccessStories */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="success-stories-form">

    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'video')->fileInput(['maxlength' => true]) ?>
    <?php
    if ($model->video != '' && $model->id != "") {
                $video = explode(',', $model->video);
                if (!empty($video)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<a href="' . Yii::$app->homeUrl . '../images/success-stories/video' . $id . '.' . $model->video . '?' . rand() . '" target="_blank" />click</a>';
                }
                ?>
            <?php }
            ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'thump_image')->fileInput(['maxlength' => true])->hint('Diamension : 638 * 426') ?>
    <?php
    if ($model->thump_image != '' && $model->id != "") {
                $thump_image = explode(',', $model->thump_image);
                if (!empty($thump_image)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/success-stories/thump_image' . $id . '.' . $model->thump_image . '?' . rand() . '" />';
                }
                ?>
            <?php }
            ?>
    </div>
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true]) ?>
    </div>
    

    <div class='col-md-12 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'description')->widget(CKEditor::className(), [
		'options' => ['rows' => 4],
		'preset' => 'custom'
	]) ?>
    </div>
    </div>
    <!-- <?= $form->field($model, 'CB')->textInput() ?>

    <?= $form->field($model, 'UB')->textInput() ?>

    <?= $form->field($model, 'DOC')->textInput() ?>

    <?= $form->field($model, 'DOU')->textInput() ?> -->

    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12'>
            <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
