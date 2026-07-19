<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;

/* @var $this yii\web\View */
/* @var $model common\models\MetaTags */
/* @var $form yii\widgets\ActiveForm */
?>
<style>
    .CodeMirror { height: auto; border: 1px solid #ddd; }
    .CodeMirror-scroll { max-height: 200px; }
    .CodeMirror pre { padding-left: 7px; line-height: 1.25; }
    .banner { background: #ffc; padding: 6px; border-bottom: 2px solid silver;  }
    .banner div { margin: 0 auto; max-width: 700px; text-align: center; }
</style>
<div class="meta-tags-form form-inline">

    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
             <?= $form->field($model, 'meta_title')->textarea(['rows' => 6]) ?>
        </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
           
                         <?= $form->field($model, 'meta_keyword')->textarea(['rows' => 6]) ?>

        </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'meta_description')->textarea(['rows' => 6]) ?>
        </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
           <?= $form->field($model, 'other_meta_tags')->textarea(['rows' => 6]) ?>
        </div>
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
<link rel="stylesheet" href="<?= Yii::$app->homeUrl; ?>css/codemirror.css">
<script src="<?= Yii::$app->homeUrl; ?>js/codemirror.js"></script>
<script>
    var editor = CodeMirror.fromTextArea(document.getElementById("metatags-other_meta_tags"), {
        lineNumbers: true,
        mode: "text/html",
        matchBrackets: true
    });
</script>
