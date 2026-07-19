<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\User */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-form form-inline">

    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
       <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'username')->textInput() ?>
        </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'email')->textInput() ?>
        </div>
        <?php
        if ($model->isNewRecord) {
            ?>
            <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
                <?= $form->field($model, 'password_hash')->passwordInput()->label('Password') ?>
            </div>
            <?php
        }
        ?>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'status')->dropDownList(['10' => 'Enabled', '9' => 'Disabled']) ?>
        </div>
    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12'>
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-block btn-success btn-sm', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>
    <?php ActiveForm::end(); ?>

</div>
