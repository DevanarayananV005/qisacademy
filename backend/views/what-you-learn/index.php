<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\WhatYouLearnSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$controler = Yii::$app->controller->id;
$this->title = 'What You Learns';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="what-you-learn-index">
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
                            <li role="presentation" class="">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span> Tools Covered</span>', ['/tools-covered/index']);
                                ?>

                            </li> 
                             <li role="presentation" class="active">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span class="active"> What You Will Learn</span>', ['/what-you-learn/index']);
                                ?>

                            </li> 
                           
                        </ul>
                    </div>
                </section>
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Create What You Learn</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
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
            'title',
            [
                'attribute' => 'sort_order',
                'format' => 'raw',
                'headerOptions' => ['style' => 'width:17%'],
                
                'value' => function ($data) {
                    return \yii\helpers\Html::textInput('sort_order', $data->sort_order,[ 'class' => 'search','data-id' => $data->id],['id'=>'sort']);
                },
            ],
            [
                'attribute' => 'status',
                'value' => function($model, $key, $index, $column) {
                 return $model->status == 0 ? 'Disabled' : 'Enabled';
                 },
                'filter' => [1 => 'Enabled', 0 => 'Disabled'],
               ],
           

               ['class' => 'yii\grid\ActionColumn', 'template' => '{update}'],
            ],
            ]); ?>
     </div>
    </div>
    </div>
    </div>
    </div>
    <script>
        $(document).ready(function(){

       
$('.search').keypress(function (e) {
    
    if(e.which == 13) {
        var name = $(this).val();
       var id = $(this).data('id');
        // console.log(name)
        $.ajax({
            type: "POST",
            url: '<?= Yii::$app->homeUrl; ?>what-you-learn/sort-order-update',
            data: {name: name, id:id},
            dataType: 'json',
            
            success: function (data)
            {
                location.reload();
            }
        });

    



    return false;       
    }

}); 
});
</script>

