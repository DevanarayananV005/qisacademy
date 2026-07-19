<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\JobsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Jobs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="jobs-index">

<div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Create Job</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                 <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                 // 'filterModel' => $searchModel,
                    'columns' => [
                     ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'course',
                'filter' => \yii\helpers\ArrayHelper::map(\common\models\Cources::find()->where(['status'=>1])->all(), 'id', 'title'),
                'value' => function ($data) {
                    if ($data->course != '') {
                        return \common\models\Cources::findOne($data->course)->title;
                    } else {
                        return '';
                    }
                }
            ],
            'job',
            'sort_order',
            [
                'attribute' => 'status',
                'value' => function($model, $key, $index, $column) {
                 return $model->status == 0 ? 'Disabled' : 'Enabled';
                 },
                'filter' => [1 => 'Enabled', 0 => 'Disabled'],
               ],     
               ['class' => 'yii\grid\ActionColumn', 'template' => '{update}{delete}'],
            ],
            ]); ?>
     </div>
    </div>
    </div>
    </div>
    </div>