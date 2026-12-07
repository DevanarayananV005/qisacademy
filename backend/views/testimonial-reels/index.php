<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Testimonial Reels';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="testimonial-reels-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <?= Html::a('<i class="fa fa-plus"></i><span> Add Reel</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'title',
                            [
                                'attribute' => 'reel_url',
                                'format' => 'raw',
                                'value' => function ($data) {
                                    return Html::a(Html::encode($data->reel_url), $data->getPublicUrl(), ['target' => '_blank', 'rel' => 'noopener']);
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
                                'header' => 'Actions',
                                'headerOptions' => ['style' => 'width:230px;'],
                                'contentOptions' => ['style' => 'white-space:nowrap;'],
                                'template' => '<div style="display:flex;flex-wrap:wrap;gap:6px;">{view}{update}{delete}</div>',
                                'buttons' => [
                                    'view' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-eye"></i> View', $url, ['class' => 'btn btn-info btn-xs', 'style' => 'margin:0;', 'title' => 'View reel', 'data-pjax' => '0']);
                                    },
                                    'update' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-edit"></i> Update', $url, ['class' => 'btn btn-primary btn-xs', 'style' => 'margin:0;', 'title' => 'Update reel', 'data-pjax' => '0']);
                                    },
                                    'delete' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                            'class' => 'btn btn-danger btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'Delete reel',
                                            'data-confirm' => 'Delete this reel?',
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
