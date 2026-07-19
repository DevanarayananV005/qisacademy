<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\AboutSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="about-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'sub_title1') ?>

    <?= $form->field($model, 'description') ?>

    <?= $form->field($model, 'main_title1') ?>

    <?= $form->field($model, 'sub_title2') ?>

    <?php // echo $form->field($model, 'title1') ?>

    <?php // echo $form->field($model, 'title1_count') ?>

    <?php // echo $form->field($model, 'title2') ?>

    <?php // echo $form->field($model, 'title2_count') ?>

    <?php // echo $form->field($model, 'title3') ?>

    <?php // echo $form->field($model, 'title3_count') ?>

    <?php // echo $form->field($model, 'main_title2') ?>

    <?php // echo $form->field($model, 'sub_title3') ?>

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
