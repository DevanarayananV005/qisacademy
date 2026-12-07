<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Certificates */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Certificates', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Manage Certificates</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;']) ?>
                    <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'style' => 'margin:0;',
                        'data' => ['confirm' => 'Are you sure you want to delete this certificate?', 'method' => 'post'],
                    ]) ?>
                </div>
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'id',
                        'title',
                        [
                            'attribute' => 'image',
                            'format' => 'raw',
                            'value' => $model->hasImageFile()
                                ? Html::img($model->imageUrl() . '?' . time(), ['width' => 320, 'style' => 'border:2px solid #d2d2d2;', 'alt' => $model->image_alt ?: $model->title])
                                : '(image file missing on the server: upload it with Update)',
                        ],
                        'image_alt',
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
