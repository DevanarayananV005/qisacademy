<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Why Choose Us';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="why-choose-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?> - Cards</h3>
                </div>
                <div class="panel-body">
                    <?= Html::a('<i class="fa fa-plus"></i><span> Add Card</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <p class="text-muted">These cards appear in the "Why Choose QIS Academy?" section of the home page, in this order. Only Active cards are shown.</p>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'title',
                            'description',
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
                                        return Html::a('<i class="fa fa-eye"></i> View', $url, ['class' => 'btn btn-info btn-xs', 'style' => 'margin:0;', 'title' => 'View card', 'data-pjax' => '0']);
                                    },
                                    'update' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-edit"></i> Update', $url, ['class' => 'btn btn-primary btn-xs', 'style' => 'margin:0;', 'title' => 'Update card', 'data-pjax' => '0']);
                                    },
                                    'delete' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                            'class' => 'btn btn-danger btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'Delete card',
                                            'data-confirm' => 'Delete the card "' . $data->title . '"?',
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
