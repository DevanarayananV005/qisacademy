<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\CourcesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$controler = Yii::$app->controller->id;
$this->title = 'Courses';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cources-index">

 <!--<div class="topnav">-->
 <!--               <?=  Html::a('<i class="fa fa-list"></i><span>  Courses</span>', ['/cources/index'] ) ?>-->
 <!--               <?=  Html::a('<i class="fa fa-list"></i><span> Tools Covered</span>', ['/tools-covered/index']) ?>-->
 <!--               <?=  Html::a('<i class="fa fa-list"></i><span> What You Learn</span>', ['/what-you-learn/index']) ?>-->
 <!--              </div>-->
<div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <section id="tabs4">
                    <div class="card1">
                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" class="active">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span>  Courses</span>', ['/cources/index'] );
                                ?>
                            </li>
                            <li role="presentation" class="">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span class=""> Add Tools</span>', ['/tools/index']);
                                ?>

                            </li> 
                            <li role="presentation" class="">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span> Tools Covered</span>', ['/tools-covered/index']);
                                ?>

                            </li> 
                             <li role="presentation" class="">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span> What You Will Learn</span>', ['/what-you-learn/index']);
                                ?>

                            </li> 
                           
                        </ul>
                    </div>
                </section>
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
              
                <?=  Html::a('<i class="fa fa-list"></i><span> Create Courses</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>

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
                   $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/cources/image' . $id . '.' . $data->image . '?' . rand() . '" " />';
                  return $img;
              },
               ],
               [
                'attribute' => 'icon',
                'format' => 'raw',
                'value' => function ($data) {
              if (!empty($data->icon))
              $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                   $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/cources/icon' . $id . '.' . $data->icon . '?' . rand() . '" " />';
                  return $img;
              },
               ],
            'duration',

            ['class' => 'yii\grid\ActionColumn', 'template' => '{update}'],
        ],
        ]); ?>
 </div>
</div>
</div>
</div>
</div>
<style>
body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
}

.topnav {
  overflow: hidden;
  background-color: #333;
}

.topnav a {
  float: left;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

.topnav a:hover {
  background-color: #ddd;
  color: black;
}

.topnav a.active {
  background-color: #04AA6D;
  color: white;
}
</style>
