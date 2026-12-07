<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model common\models\HeroSection */
?>

<div class="hero-section-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
        <div class="col-md-12">
            <?= $form->field($model, 'hero_pill')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'hero_header')->widget(CKEditor::className(), [
                'options' => ['rows' => 6],
                'preset' => 'full',
                'clientOptions' => [
                    // CKEditor's content filter removes tags/classes it does not know (e.g. <span class="text-red">).
                    // The hero heading needs them, and only admins can edit this field.
                    'allowedContent' => true,
                    // Do not write apostrophes as &#39;
                    'entities_additional' => '',
                    // One-click way to colour a word red (select the text, choose Styles > Red text).
                    'stylesSet' => [
                        ['name' => 'Red text', 'element' => 'span', 'attributes' => ['class' => 'text-red']],
                    ],
                ],
            ]) ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'hero_description')->textarea(['rows' => 5]) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'imageFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp'])
                ->hint($model->isNewRecord ? 'JPG, PNG or WEBP, max 5 MB.' : 'Leave empty to keep the current image. JPG, PNG or WEBP, max 5 MB.') ?>
            <?php if (!$model->isNewRecord && $model->imageUrl()) { ?>
                <p>Current image:</p>
                <img width="150" style="border: 2px solid #d2d2d2;" src="<?= Html::encode($model->imageUrl() . '?' . time()) ?>" alt="Hero section image">
                <br><br>
            <?php } ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Add Hero Section' : 'Update Hero Section', ['class' => 'btn btn-success', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
