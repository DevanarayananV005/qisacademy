<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingTools */
/* @var $category common\models\TrainingToolsCategory */

$this->title = 'Add Training Tool';
$this->params['breadcrumbs'][] = ['label' => 'Training Tools', 'url' => ['training-tools-category/index']];
$this->params['breadcrumbs'][] = ['label' => $category->name, 'url' => ['training-tools-category/view', 'id' => $category->id]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?> to "<?= Html::encode($category->name) ?>"</h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Back to ' . Html::encode($category->name) . '</span>', ['training-tools-category/view', 'id' => $category->id], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <?= $this->render('_form', ['model' => $model]) ?>
            </div>
        </div>
    </div>
</div>
