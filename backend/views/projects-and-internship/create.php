<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ProjectsAndInternship */

$this->title = 'Create Projects And Internship';
$this->params['breadcrumbs'][] = ['label' => 'Projects And Internships', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>

            </div>
            <div class="panel-body">
                <!-- <?=  Html::a('<i class="fa fa-list"></i><span> Manage About Poject and Internship</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?> -->
                <div class="slider-create">
                    <?= $this->render('_form', [
                    'model' => $model,
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>
