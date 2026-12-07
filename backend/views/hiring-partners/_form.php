<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use common\models\HiringPartners;

/* @var $this yii\web\View */
/* @var $model common\models\HiringPartners */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="hiring-partners-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'logo_alt')->textInput(['maxlength' => true])->hint('Alternative text for the logo image (defaults to the name on the website when empty).') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'logoFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp'])
                ->hint($model->isNewRecord ? 'JPG, PNG or WEBP, max 2 MB. Recommended size: 140 x 56.' : 'Leave empty to keep the current logo. JPG, PNG or WEBP, max 2 MB. Recommended size: 140 x 56.') ?>
            <?php if (!$model->isNewRecord && $model->logoUrl()) { ?>
                <p>Current logo:</p>
                <img width="120" style="border: 2px solid #d2d2d2; background:#fff; padding:4px;" src="<?= Html::encode($model->logoUrl() . '?' . time()) ?>" alt="<?= Html::encode($model->logo_alt ?: $model->name) ?>">
                <br><br>
            <?php } ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'marquee_row')->dropDownList(HiringPartners::rowLabels()) ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'sort_order')->textInput(['type' => 'number'])->hint('Lower numbers appear first within the row.') ?>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-12">
            <?= $form->field($model, 'status')->dropDownList(HiringPartners::statusLabels()) ?>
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
