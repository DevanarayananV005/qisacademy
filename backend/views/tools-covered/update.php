<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ToolsCovered */

$this->title = 'Update Tools Covered: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Tools Covereds', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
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
               <!-- <div class="topnav">
                <?=  Html::a('<i class="fa fa-list"></i><span> Cources</span>', ['create']) ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Tools Covered</span>', ['/tools-covered/index']) ?>
               </div> -->
                <div class="slider-create">
                    <?= $this->render('_form', [
                    'model' => $model,
                    ]) ?>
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
