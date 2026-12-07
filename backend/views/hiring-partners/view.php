<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\HiringPartners */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Hiring Partners', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <?= Html::a('<i class="fa fa-list"></i> Manage Hiring Partners', ['index'], ['class' => 'btn btn-info btn-sm', 'style' => 'margin:0;']) ?>
                    <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;']) ?>
                    <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'style' => 'margin:0;',
                        'data' => [
                            'confirm' => 'Are you sure you want to delete this hiring partner?',
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>

                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'id',
                        'name',
                        [
                            'attribute' => 'logo',
                            'format' => 'raw',
                            'value' => $model->logoUrl()
                                ? Html::img($model->logoUrl() . '?' . time(), ['width' => 140, 'style' => 'border:2px solid #d2d2d2;background:#fff;padding:4px;', 'alt' => $model->logo_alt ?: $model->name])
                                : '(no logo)',
                        ],
                        'logo_alt',
                        ['attribute' => 'marquee_row', 'value' => $model->getRowLabel()],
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
