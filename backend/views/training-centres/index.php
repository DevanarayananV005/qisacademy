<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Training Centres';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="training-centres-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <?= Html::a('<i class="fa fa-edit"></i><span> Edit Section Heading &amp; Google Logo</span>', ['/training-centres-settings/update'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <?= Html::a('<i class="fa fa-plus"></i><span> Add Training Centre</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <p class="text-muted">These centres appear in the "IT Training Centres Across Kerala" section of the home page. Only Active centres are shown. Each centre belongs to one pin of the Kerala map (Kochi, Trivandrum, Calicut or Kannur).</p>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            [
                                'attribute' => 'centre_key',
                                'value' => function ($data) {
                                    return $data->getCentreKeyLabel();
                                },
                            ],
                            'name',
                            'rating',
                            'phone',
                            [
                                'label' => 'Photos',
                                'format' => 'raw',
                                'value' => function ($data) {
                                    $out = '';
                                    for ($n = 1; $n <= 3; $n++) {
                                        if ($data->hasPhotoFile($n)) {
                                            $out .= Html::img($data->photoUrl($n) . '?' . time(), ['width' => 60, 'style' => 'border:2px solid #d2d2d2;margin-right:4px;', 'alt' => $data->name]);
                                        }
                                    }
                                    return $out ?: '<span class="text-warning">no photos</span>';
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
                                        return Html::a('<i class="fa fa-eye"></i> View', $url, ['class' => 'btn btn-info btn-xs', 'style' => 'margin:0;', 'title' => 'View centre', 'data-pjax' => '0']);
                                    },
                                    'update' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-edit"></i> Update', $url, ['class' => 'btn btn-primary btn-xs', 'style' => 'margin:0;', 'title' => 'Update centre', 'data-pjax' => '0']);
                                    },
                                    'delete' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                            'class' => 'btn btn-danger btn-xs',
                                            'style' => 'margin:0;',
                                            'title' => 'Delete centre',
                                            'data-confirm' => 'Delete the centre "' . $data->name . '"?',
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
