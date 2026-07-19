<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ToolsCoveredSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$controler = Yii::$app->controller->id;
$this->title = 'Tools Covereds';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="tools-covered-index">
 <!--<div class="topnav">-->
 <!--               <?=  Html::a('<i class="fa fa-list"></i><span>  Courses</span>', ['/cources/index'],['class' =>  $controler == 'cources' ? 'active' : ''] ) ?>-->
 <!--               <?=  Html::a('<i class="fa fa-list"></i><span> Tools Covered</span>', ['/tools-covered/index'],['class' =>  $controler == 'tools-covered' ? 'active' : '']) ?>-->
 <!--               <?=  Html::a('<i class="fa fa-list"></i><span> What You Learn</span>', ['/what-you-learn/index'],['class' =>  $controler == 'what-you-learn' ? 'active' : '']) ?>-->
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
                            <li role="presentation" class="">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span>  Courses</span>', ['/cources/index'] );
                                ?>
                            </li>
                            <li role="presentation" class="">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span class=""> Add Tools</span>', ['/tools/index']);
                                ?>

                            </li>
                            <li role="presentation" class="active">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span class="active"> Tools Covered for each Course</span>', ['/tools-covered/index']);
                                ?>

                            </li> 
                             <li role="presentation" >
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span > What You Will Learn</span>', ['/what-you-learn/index']);
                                ?>

                            </li> 
                           
                        </ul>
                    </div>
                </section>
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
               
                <?=  Html::a('<i class="fa fa-list"></i><span> Create Tools Covereds</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                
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
                    // [
                    //     'attribute' => 'tools',
                    //     'format' => 'raw',
                    //     'value' => function ($data) {
                    //   if (!empty($data->tools))
                    //   $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                    //        $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/tools/tools' . $id . '.' . $data->tools . '?' . rand() . '" " />';
                    //       return $img;
                    //   },
                    //    ],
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

