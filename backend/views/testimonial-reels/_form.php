<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\InstagramReels;

/* @var $this yii\web\View */
/* @var $model common\models\InstagramReels */
?>

<div class="testimonial-reels-form">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true])->hint('Optional label, shown only in the admin panel (e.g. "Reel 7").') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'reel_url')->textInput(['maxlength' => true, 'placeholder' => 'https://www.instagram.com/reel/DZr_9IpjUaV/'])
                ->hint('Paste the reel link from Instagram. It is saved in embed form (.../embed/).') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number'])->hint('Lower numbers appear first.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(InstagramReels::statusLabels()) ?>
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
