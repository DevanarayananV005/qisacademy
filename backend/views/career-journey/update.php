<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\CareerJourney */

$this->title = 'Update Chapter: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Career Journey', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Manage Career Journey</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <?= $this->render('_form', ['model' => $model]) ?>
            </div>
        </div>
    </div>
</div>
