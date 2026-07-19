<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\WhatYouLearnPointsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'What You Learn Points';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="what-you-learn-points-index">

<div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Create What You Learn</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                 <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                 // 'filterModel' => $searchModel,
                    'columns' => [
                     ['class' => 'yii\grid\SerialColumn'],
                     [
                        'attribute' => 'what_you_learn',
                        'filter' => \yii\helpers\ArrayHelper::map(\common\models\WhatYouLearn::find()->where(['status' => 1])->all(), 'id', 'title'),
                        'value' => function ($data) {
                            if ($data->what_you_learn != '') {
                                return \common\models\WhatYouLearn::findOne($data->what_you_learn)->title;
                            } else {
                                return '';
                            }
                        }
                    ],
            'sub_points',
            'sort_order',
            [
                'attribute' => 'status',
                'value' => function($model, $key, $index, $column) {
                 return $model->status == 0 ? 'Disabled' : 'Enabled';
                 },
                'filter' => [1 => 'Enabled', 0 => 'Disabled'],
               ],
           
            //'CB',
            //'UB',
            //'DOC',
            //'DOU',

            ['class' => 'yii\grid\ActionColumn', 'template' => '{update}{delete}'],
        ],
        ]); ?>
 </div>
</div>
</div>
</div>
</div>

