<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\LiloSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="lilo-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'main_title') ?>

    <?= $form->field($model, 'main_subtitle') ?>

    <?= $form->field($model, 'main_image') ?>

    <?= $form->field($model, 'main_image_alt') ?>

    <?php // echo $form->field($model, 'title1') ?>

    <?php // echo $form->field($model, 'subtitle1') ?>

    <?php // echo $form->field($model, 'icon1') ?>

    <?php // echo $form->field($model, 'icon1_alt') ?>

    <?php // echo $form->field($model, 'title2') ?>

    <?php // echo $form->field($model, 'subtitle2') ?>

    <?php // echo $form->field($model, 'icon2') ?>

    <?php // echo $form->field($model, 'icon2_alt') ?>

    <?php // echo $form->field($model, 'title3') ?>

    <?php // echo $form->field($model, 'subtitle3') ?>

    <?php // echo $form->field($model, 'icon3') ?>

    <?php // echo $form->field($model, 'icon3_alt') ?>

    <?php // echo $form->field($model, 'CB') ?>

    <?php // echo $form->field($model, 'UB') ?>

    <?php // echo $form->field($model, 'DOC') ?>

    <?php // echo $form->field($model, 'DOU') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
