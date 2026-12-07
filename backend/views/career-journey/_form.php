<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\CareerJourney;

/* @var $this yii\web\View */
/* @var $model common\models\CareerJourney */
?>

<div class="career-journey-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true])->hint('e.g. "Discover Your Direction".') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'micro_text')->textInput(['maxlength' => true])->hint('Short line shown under the description, e.g. "Explore your potential".') ?>
        </div>
        <div class="col-md-12">
            <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'imageFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp'])
                ->hint($model->isNewRecord ? 'JPG, PNG or WEBP, max 5 MB. Recommended size: 640 x 440.' : 'Leave empty to keep the current image. JPG, PNG or WEBP, max 5 MB. Recommended size: 640 x 440.') ?>
            <?php if (!$model->isNewRecord) { ?>
                <?php if ($model->imageUrl()) { ?>
                    <p>Current image:</p>
                    <img width="180" style="border: 2px solid #d2d2d2;" src="<?= Html::encode($model->imageUrl() . '?' . time()) ?>" alt="<?= Html::encode($model->image_alt ?: $model->title) ?>">
                    <br><br>
                <?php } else { ?>
                    <p class="text-muted">No image uploaded yet. Upload one to show a picture for this chapter on the website.</p>
                <?php } ?>
            <?php } ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number'])->hint('Lower numbers come first. The chapter number on the website follows this order.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(CareerJourney::statusLabels()) ?>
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
