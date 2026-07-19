<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\TitlesAndSubtitlesSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="titles-and-subtitles-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'brochure_download_title') ?>

    <?= $form->field($model, 'what_learn_title') ?>

    <?= $form->field($model, 'why_qis_title') ?>

    <?= $form->field($model, 'why_qis_subtitle') ?>

    <?php // echo $form->field($model, 'studentsay_title') ?>

    <?php // echo $form->field($model, 'studentsay_sub_title') ?>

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
