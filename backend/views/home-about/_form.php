<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;
use common\models\HomeAbout;

/* @var $this yii\web\View */
/* @var $model common\models\HomeAbout */
?>

<div class="home-about-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
        <div class="col-md-4 col-sm-12 col-xs-12">
            <?= $form->field($model, 'badge')->textInput(['maxlength' => true])->hint('Small label above the title, e.g. "Who We Are".') ?>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true])->hint('e.g. "About".') ?>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
            <?= $form->field($model, 'title_highlight')->textInput(['maxlength' => true])->hint('Shown in red after the title, e.g. "QIS Academy".') ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'description')->widget(CKEditor::className(), [
                'options' => ['rows' => 8],
                'preset' => 'full',
                'clientOptions' => [
                    // Keep every tag/class typed in the editor (e.g. <em class="hl">); only admins edit this field.
                    'allowedContent' => true,
                    'entities_additional' => '',
                    'stylesSet' => [
                        ['name' => 'Highlight', 'element' => 'em', 'attributes' => ['class' => 'hl']],
                    ],
                ],
            ]) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'imageFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp'])
                ->hint($model->isNewRecord ? 'JPG, PNG or WEBP, max 5 MB. Recommended size: 420 x 450.' : 'Leave empty to keep the current image. JPG, PNG or WEBP, max 5 MB. Recommended size: 420 x 450.') ?>
            <?php if (!$model->isNewRecord && $model->imageUrl()) { ?>
                <p>Current image:</p>
                <img width="150" style="border: 2px solid #d2d2d2;" src="<?= Html::encode($model->imageUrl() . '?' . time()) ?>" alt="Home about image">
                <br><br>
            <?php } ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(HomeAbout::statusLabels()) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'button_text')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'button_link')->textInput(['maxlength' => true])->hint('e.g. /about') ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Add Home About' : 'Update Home About', ['class' => 'btn btn-success', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
