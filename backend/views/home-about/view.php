<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\HomeAbout */

$this->title = 'Home About';
$this->params['breadcrumbs'][] = ['label' => 'Home About', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'View';
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Back to Home About</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <br>
                <?= $this->render('_actions', ['model' => $model, 'showView' => false]) ?>
                <?= $this->render('_details', ['model' => $model]) ?>
            </div>
        </div>
    </div>
</div>
