<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\TrainingCentres;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingCentres */
?>

<div class="training-centres-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'centre_key')->dropDownList(TrainingCentres::centreKeyLabels(), ['prompt' => 'Select map location'])
                ->hint('The pin / district of the Kerala map this centre belongs to. Each location can be used once.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true])->hint('Shown as the centre title, e.g. "Kochi".') ?>
        </div>
        <div class="col-md-12 col-xs-12">
            <?= $form->field($model, 'address')->textarea(['rows' => 2, 'maxlength' => true]) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'address_link')->textInput(['maxlength' => true])->hint('Google Maps link opened when the address is clicked.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'phone')->textInput(['maxlength' => true])->hint('e.g. 095677 63448. When empty, the default number of the website is shown.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'coords')->textInput(['maxlength' => true])->hint('"latitude,longitude" for the Google map and Get Directions, e.g. 9.9677,76.3007.') ?>
        </div>
        <div class="col-md-3 col-sm-3 col-xs-6">
            <?= $form->field($model, 'zoom')->textInput(['type' => 'number', 'min' => 1, 'max' => 21])->hint('Google map zoom (1-21).') ?>
        </div>
        <div class="col-md-3 col-sm-3 col-xs-6">
            <?= $form->field($model, 'rating')->textInput(['type' => 'number', 'step' => '0.1', 'min' => 0, 'max' => 5])->hint('0 - 5. Leave empty to hide the rating.') ?>
        </div>
        <?php for ($n = 1; $n <= 3; $n++) { ?>
            <div class="col-md-4 col-sm-4 col-xs-12">
                <?= $form->field($model, 'photoFile' . $n)->fileInput(['accept' => '.jpg,.jpeg,.png,.webp'])
                    ->hint('JPG, PNG or WEBP, max 5 MB.' . ($model->isNewRecord ? '' : ' Leave empty to keep the current photo.')) ?>
                <?php if (!$model->isNewRecord && $model->hasPhotoFile($n)) { ?>
                    <img width="160" style="border: 2px solid #d2d2d2;" src="<?= Html::encode($model->photoUrl($n) . '?' . time()) ?>" alt="<?= Html::encode($model->name) ?>">
                    <br><br>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="col-md-3 col-sm-3 col-xs-12">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number'])->hint('Lower numbers come first.') ?>
        </div>
        <div class="col-md-3 col-sm-3 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(TrainingCentres::statusLabels()) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-success', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>
