<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TrainingToolsCategory */
/* @var $toolsProvider yii\data\ActiveDataProvider the tools of this category */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Training Tools', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Category: <?= Html::encode($model->name) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Back to Categories</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <?= Html::a('<i class="fa fa-edit"></i> Update Category', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;']) ?>
                    <?= Html::a('<i class="fa fa-trash"></i> Delete Category', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'style' => 'margin:0;',
                        'data' => [
                            'confirm' => 'Delete the category "' . $model->name . '"?' . ($toolsProvider->totalCount ? ' Its ' . $toolsProvider->totalCount . ' training tools will be deleted too.' : ''),
                            'method' => 'post',
                        ],
                    ]) ?>
                </div>
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'name',
                        'icon',
                        'sort_order',
                        ['attribute' => 'status', 'value' => $model->getStatusLabel()],
                        'DOC',
                        'DOU',
                    ],
                ]) ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Training tools in "<?= Html::encode($model->name) ?>" (<?= (int)$toolsProvider->totalCount ?>)</h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-plus"></i><span> Add Training Tool</span>', ['training-tools/create', 'category_id' => $model->id], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <?= GridView::widget([
                    'dataProvider' => $toolsProvider,
                    'emptyText' => 'No training tools in this category yet.',
                    'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],
                        'name',
                        [
                            'attribute' => 'image',
                            'format' => 'raw',
                            'value' => function ($data) {
                                return $data->imageUrl()
                                    ? Html::img($data->imageUrl() . '?' . time(), ['width' => 60, 'style' => 'border:2px solid #d2d2d2;background:#fff;padding:3px;', 'alt' => $data->name])
                                    : '';
                            },
                        ],
                        'sort_order',
                        [
                            'attribute' => 'status',
                            'value' => function ($data) {
                                return $data->getStatusLabel();
                            },
                        ],
                        [
                            // The admin theme does not ship the glyphicon font, so the buttons use Font Awesome icons and text.
                            'class' => 'yii\grid\ActionColumn',
                            'controller' => 'training-tools',
                            'header' => 'Actions',
                            'headerOptions' => ['style' => 'width:230px;'],
                            'contentOptions' => ['style' => 'white-space:nowrap;'],
                            'template' => '<div style="display:flex;flex-wrap:wrap;gap:6px;">{view}{update}{delete}</div>',
                            'buttons' => [
                                'view' => function ($url, $data) {
                                    return Html::a('<i class="fa fa-eye"></i> View', $url, ['class' => 'btn btn-info btn-xs', 'style' => 'margin:0;', 'title' => 'View tool', 'data-pjax' => '0']);
                                },
                                'update' => function ($url, $data) {
                                    return Html::a('<i class="fa fa-edit"></i> Update', $url, ['class' => 'btn btn-primary btn-xs', 'style' => 'margin:0;', 'title' => 'Update tool', 'data-pjax' => '0']);
                                },
                                'delete' => function ($url, $data) {
                                    return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                        'class' => 'btn btn-danger btn-xs',
                                        'style' => 'margin:0;',
                                        'title' => 'Delete tool',
                                        'data-confirm' => 'Delete the training tool "' . $data->name . '"?',
                                        'data-method' => 'post',
                                        'data-pjax' => '0',
                                    ]);
                                },
                            ],
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>
