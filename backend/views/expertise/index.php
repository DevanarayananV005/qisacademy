<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ExpertiseSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Expertises';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="expertise-index">

<div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Create Expertise</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                 <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                 // 'filterModel' => $searchModel,
                    'columns' => [
                     ['class' => 'yii\grid\SerialColumn'],
            'title',
            [
                'attribute' => 'image',
                'format' => 'raw',
                'value' => function ($data) {
              if (!empty($data->image))
              $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                   $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/expertise/image' . $id . '.' . $data->image . '?' . rand() . '" " />';
                  return $img;
              },
               ],
               [
                'attribute' => 'icon',
                'format' => 'raw',
                'value' => function ($data) {
              if (!empty($data->icon))
              $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                   $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/expertise/icon' . $id . '.' . $data->icon . '?' . rand() . '" " />';
                  return $img;
              },
               ],
            //'status',
            //'sort_order',
            ['class' => 'yii\grid\ActionColumn', 'template' => '{update}{delete}'],
        ],
        ]); ?>
 </div>
</div>
</div>
</div>
</div>
