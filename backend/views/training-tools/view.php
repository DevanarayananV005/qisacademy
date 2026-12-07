<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingTools */

$category = $model->category;
$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Training Tools', 'url' => ['training-tools-category/index']];
$this->params['breadcrumbs'][] = ['label' => $category->name, 'url' => ['training-tools-category/view', 'id' => $category->id]];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Back to ' . Html::encode($category->name) . '</span>', ['training-tools-category/view', 'id' => $category->id], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;']) ?>
                    <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'style' => 'margin:0;',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this training tool?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'id',
                        ['attribute' => 'category_id', 'value' => $category->name],
                        'name',
                        [
                            'attribute' => 'image',
                            'format' => 'raw',
                            'value' => $model->imageUrl()
                                ? Html::img($model->imageUrl() . '?' . time(), ['width' => 120, 'style' => 'border:2px solid #d2d2d2;background:#fff;padding:4px;', 'alt' => $model->name])
                                : '(no image)',
                        ],
                        'sort_order',
                        ['attribute' => 'status', 'value' => $model->getStatusLabel()],
                        'DOC',
                        'DOU',
                    ],
                ]) ?>
            </div>
        </div>
    </div>
</div>
