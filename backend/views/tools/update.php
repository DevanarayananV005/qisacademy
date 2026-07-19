<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Tools */

$this->title = 'Update Tools: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Tools', 'url' => ['index']];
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
                            <li role="presentation" class="active">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span class="active"> Add Tools</span>', ['/tools/index']);
                                ?>

                            </li>
                            <li role="presentation" class="">
                                <?php
                                echo Html::a('<i class="fa fa-list"></i><span class=""> Tools Covered for each Course</span>', ['/tools-covered/index']);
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
                <?=  Html::a('<i class="fa fa-list"></i><span> Manage Tools</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <div class="slider-create">
                    <?= $this->render('_form', [
                    'model' => $model,
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>
