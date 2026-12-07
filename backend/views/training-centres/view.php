<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingCentres */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Training Centres', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$photoRows = [];
for ($n = 1; $n <= 3; $n++) {
    $photoRows[] = [
        'label' => 'Photo ' . $n,
        'format' => 'raw',
        'value' => $model->hasPhotoFile($n)
            ? Html::img($model->photoUrl($n) . '?' . time(), ['width' => 240, 'style' => 'border:2px solid #d2d2d2;', 'alt' => $model->name])
            : '(no photo)',
    ];
}
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Manage Training Centres</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;']) ?>
                    <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'style' => 'margin:0;',
                        'data' => ['confirm' => 'Are you sure you want to delete this centre?', 'method' => 'post'],
                    ]) ?>
                </div>
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => array_merge([
                        'id',
                        ['attribute' => 'centre_key', 'value' => $model->getCentreKeyLabel()],
                        'name',
                        'address',
                        'address_link',
                        'phone',
                        'coords',
                        'zoom',
                        'rating',
                    ], $photoRows, [
                        'sort_order',
                        ['attribute' => 'status', 'value' => $model->getStatusLabel()],
                        'DOC',
                        'DOU',
                    ]),
                ]) ?>
            </div>
        </div>
    </div>
</div>
