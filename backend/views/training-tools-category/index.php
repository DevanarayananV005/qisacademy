<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\TrainingTools;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Training Tools';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="training-tools-category-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?> - Categories</h3>
                </div>
                <div class="panel-body">
                    <?= Html::a('<i class="fa fa-plus"></i><span> Add Training Tool Category</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <p class="text-muted">Add a category first, then open it (View) to add its training tools.</p>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'name',
                            'icon',
                            [
                                'label' => 'Tools',
                                'value' => function ($data) {
                                    return TrainingTools::find()->where(['category_id' => $data->id])->count();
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
                                        return Html::a('<i class="fa fa-eye"></i> View', $url, [
                                            'class' => 'btn btn-info btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'View this category and its training tools',
                                            'data-pjax' => '0',
                                        ]);
                                    },
                                    'update' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-edit"></i> Update', $url, [
                                            'class' => 'btn btn-primary btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'Update category',
                                            'data-pjax' => '0',
                                        ]);
                                    },
                                    'delete' => function ($url, $data) {
                                        $count = TrainingTools::find()->where(['category_id' => $data->id])->count();
                                        $message = 'Delete the category "' . $data->name . '"?' . ($count ? ' Its ' . $count . ' training tools will be deleted too.' : '');
                                        return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                            'class' => 'btn btn-danger btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'Delete category',
                                            'data-confirm' => $message,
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
