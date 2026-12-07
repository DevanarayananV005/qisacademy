<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Certificates';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="certificates-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <?= Html::a('<i class="fa fa-plus"></i><span> Add Certificate</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <p class="text-muted">These certificates appear in the "Certificates You Earn" carousel of the home page, in this order. Only Active certificates that have an image are shown.</p>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'title',
                            [
                                'attribute' => 'image',
                                'format' => 'raw',
                                'value' => function ($data) {
                                    return $data->hasImageFile()
                                        ? Html::img($data->imageUrl() . '?' . time(), ['width' => 110, 'style' => 'border:2px solid #d2d2d2;', 'alt' => $data->image_alt ?: $data->title])
                                        : '<span class="text-warning">image file missing</span>';
                                },
                            ],
                            'image_alt',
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
                                        return Html::a('<i class="fa fa-eye"></i> View', $url, ['class' => 'btn btn-info btn-xs', 'style' => 'margin:0;', 'title' => 'View certificate', 'data-pjax' => '0']);
                                    },
                                    'update' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-edit"></i> Update', $url, ['class' => 'btn btn-primary btn-xs', 'style' => 'margin:0;', 'title' => 'Update certificate', 'data-pjax' => '0']);
                                    },
                                    'delete' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                            'class' => 'btn btn-danger btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'Delete certificate',
                                            'data-confirm' => 'Delete the certificate "' . $data->title . '"?',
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
