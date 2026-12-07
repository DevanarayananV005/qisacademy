<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingCentresSettings */

$this->title = 'Training Centres Section Heading & Google Logo';
$this->params['breadcrumbs'][] = ['label' => 'Training Centres', 'url' => ['/training-centres/index']];
$this->params['breadcrumbs'][] = 'Section Heading';
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Manage Training Centres</span>', ['/training-centres/index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
                <div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12">
                        <?= $form->field($model, 'eyebrow')->textInput(['maxlength' => true])->hint('Small red text above the title, e.g. "Locations".') ?>
                    </div>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
                    </div>
                    <div class="col-md-12 col-xs-12">
                        <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <?= $form->field($model, 'logoFile')->fileInput(['accept' => '.jpg,.jpeg,.png,.webp,.svg'])
                            ->hint('Shown next to the star rating of each centre. JPG, PNG, WEBP or SVG, max 2 MB. Recommended size: 112 x 40. Leave empty to keep the current logo.') ?>
                        <p>Current logo:</p>
                        <img height="40" style="border: 2px solid #d2d2d2;padding:4px;background:#fff;" src="<?= Html::encode($model->logoUrl() . '?' . time()) ?>" alt="Google">
                        <br><br>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <?= Html::submitButton('Update', ['class' => 'btn btn-success', 'style' => 'float:right;']) ?>
                        </div>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
