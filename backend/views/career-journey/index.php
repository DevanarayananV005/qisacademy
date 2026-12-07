<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Career Journey';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="career-journey-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?> - Chapters</h3>
                </div>
                <div class="panel-body">
                    <?= Html::a('<i class="fa fa-plus"></i><span> Add Chapter</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <p class="text-muted">The chapters are shown on the home page in this order. Only Active chapters appear; the "CHAPTER 01 / 06" numbers follow the order and the number of active chapters.</p>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'title',
                            [
                                'attribute' => 'image',
                                'format' => 'raw',
                                'value' => function ($data) {
                                    return $data->imageUrl()
                                        ? Html::img($data->imageUrl() . '?' . time(), ['width' => 90, 'style' => 'border:2px solid #d2d2d2;', 'alt' => $data->image_alt ?: $data->title])
                                        : '<span class="text-muted">no image</span>';
                                },
                            ],
                            'micro_text',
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
                                'header' => 'Actions',
                                'headerOptions' => ['style' => 'width:230px;'],
                                'contentOptions' => ['style' => 'white-space:nowrap;'],
                                'template' => '<div style="display:flex;flex-wrap:wrap;gap:6px;">{view}{update}{delete}</div>',
                                'buttons' => [
                                    'view' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-eye"></i> View', $url, ['class' => 'btn btn-info btn-xs', 'style' => 'margin:0;', 'title' => 'View chapter', 'data-pjax' => '0']);
                                    },
                                    'update' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-edit"></i> Update', $url, ['class' => 'btn btn-primary btn-xs', 'style' => 'margin:0;', 'title' => 'Update chapter', 'data-pjax' => '0']);
                                    },
                                    'delete' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                            'class' => 'btn btn-danger btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'Delete chapter',
                                            'data-confirm' => 'Delete the chapter "' . $data->title . '"?',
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
</div>
