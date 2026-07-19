<?php

use yii\helpers\Html;
use yii\grid\GridView;
use kartik\export\ExportMenu;
/* @var $this yii\web\View */
/* @var $searchModel common\models\JobApplicationsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Job Applications';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="job-applications-index">

<div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <!-- <?=  Html::a('<i class="fa fa-list"></i><span> Create Faq</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?> -->
                
                 <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                 // 'filterModel' => $searchModel,
                    'columns' => [
                     ['class' => 'yii\grid\SerialColumn'],
            'name',
            'email:email',
            'phone',
           

               ['class' => 'yii\grid\ActionColumn', 'template' => '{view}{delete}'],
            ],
            ]); ?>
     </div>
    </div>
    </div>
    </div>
    </div>
