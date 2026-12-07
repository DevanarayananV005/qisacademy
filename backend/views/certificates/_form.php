<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\Certificates;

/* @var $this yii\web\View */
/* @var $model common\models\Certificates */
?>

<div class="certificates-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true])->hint('Shown under the certificate, e.g. "IBM Skills Network Certificate".') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'image_alt')->textInput(['maxlength' => true])->hint('Alternative text for the image (the title is used when empty).') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'imageFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp'])
                ->hint($model->isNewRecord ? 'JPG, PNG or WEBP, max 5 MB. Recommended size: 360 x 255.' : 'Leave empty to keep the current image. JPG, PNG or WEBP, max 5 MB. Recommended size: 360 x 255.') ?>
            <?php if (!$model->isNewRecord) { ?>
                <?php if ($model->hasImageFile()) { ?>
                    <p>Current image:</p>
                    <img width="200" style="border: 2px solid #d2d2d2;" src="<?= Html::encode($model->imageUrl() . '?' . time()) ?>" alt="<?= Html::encode($model->image_alt ?: $model->title) ?>">
                    <br><br>
                <?php } else { ?>
                    <p class="text-warning">The image file for this certificate is missing on the server. Upload it to show this certificate on the website.</p>
                <?php } ?>
            <?php } ?>
        </div>
        <div class="col-md-3 col-sm-3 col-xs-12">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number'])->hint('Lower numbers come first.') ?>
        </div>
        <div class="col-md-3 col-sm-3 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(Certificates::statusLabels()) ?>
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
