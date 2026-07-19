<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\CareersSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Careers';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="careers-index">

<div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Create Careers</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                 <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                 // 'filterModel' => $searchModel,
                    'columns' => [
                     ['class' => 'yii\grid\SerialColumn'],
            'job_title',
            'experience',
            [
                'attribute' => 'full_part',
                'value' => function($model, $key, $index, $column) {
                 return $model->full_part == 'ftime' ? 'Full Time' : 'Part Time';
                 },
                'filter' => ['ftime' => 'Full Time', 'ptime' => 'Part Time'],
               ],
            'location',
            [
                'attribute' => 'status',
                'value' => function($model, $key, $index, $column) {
                 return $model->status == 0 ? 'Disabled' : 'Enabled';
                 },
                'filter' => [1 => 'Enabled', 0 => 'Disabled'],
               ],
            'sort_order',
          

            ['class' => 'yii\grid\ActionColumn', 'template' => '{update}{delete}'],
        ],
        ]); ?>
 </div>
</div>
</div>
</div>
</div>
