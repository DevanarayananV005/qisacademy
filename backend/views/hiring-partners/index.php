<?php

use yii\helpers\Html;
use yii\grid\GridView;
use common\models\HiringPartners;

/* @var $this yii\web\View */
/* @var $searchModel common\models\HiringPartnersSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Hiring Partners';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hiring-partners-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <?= Html::a('<i class="fa fa-plus"></i><span> Add Hiring Partner</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'name',
                            [
                                'attribute' => 'logo',
                                'format' => 'raw',
                                'filter' => false,
                                'value' => function ($data) {
                                    if (!$data->logoUrl()) {
                                        return '';
                                    }
                                    return Html::img($data->logoUrl() . '?' . time(), [
                                        'width' => 90,
                                        'style' => 'border:2px solid #d2d2d2;background:#fff;padding:4px;',
                                        'alt' => $data->logo_alt ?: $data->name,
                                    ]);
                                },
                            ],
                            'logo_alt',
                            [
                                'attribute' => 'marquee_row',
                                'value' => function ($data) {
                                    return $data->getRowLabel();
                                },
                                'filter' => HiringPartners::rowLabels(),
                            ],
                            'sort_order',
                            [
                                'attribute' => 'status',
                                'value' => function ($data) {
                                    return $data->getStatusLabel();
                                },
                                'filter' => HiringPartners::statusLabels(),
                            ],
                            [
                                'class' => 'yii\grid\ActionColumn',
                                'template' => '{view} {update} {delete}',
                            ],
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>
