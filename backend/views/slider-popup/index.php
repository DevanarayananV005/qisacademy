<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\SliderPopupSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Slider Popups';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="slider-popup-index">

<div class="slider-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Create Slider popup</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                 <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                 // 'filterModel' => $searchModel,
                    'columns' => [
                     ['class' => 'yii\grid\SerialColumn'],

                     [
                        'attribute' => 'image',
                        'format' => 'raw',
                        'value' => function ($data) {
                      if (!empty($data->image))
                      $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                           $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/slider-popup/image' . $id . '.' . $data->image . '?' . rand() . '" " />';
                          return $img;
                      },
                       ],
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