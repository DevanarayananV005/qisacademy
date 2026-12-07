<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\TrainingTools;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingTools */
?>

<div class="training-tools-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'imageFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp,.svg'])
                ->hint($model->isNewRecord ? 'Optional. JPG, PNG, WEBP or SVG, max 2 MB.' : 'Leave empty to keep the current image. JPG, PNG, WEBP or SVG, max 2 MB.') ?>
            <?php if (!$model->isNewRecord && $model->imageUrl()) { ?>
                <p>Current image:</p>
                <img width="90" style="border: 2px solid #d2d2d2; background:#fff; padding:4px;" src="<?= Html::encode($model->imageUrl() . '?' . time()) ?>" alt="<?= Html::encode($model->name) ?>">
                <br><br>
            <?php } ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number'])->hint('Lower numbers appear first within the category.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(TrainingTools::statusLabels()) ?>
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
