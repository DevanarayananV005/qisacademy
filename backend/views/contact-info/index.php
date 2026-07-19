<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\ContactInfoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Contact Infos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contact-info-index">

<div class="row">
        <div class="col-md-12">

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>


                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                    
                    <!-- <?=  Html::a('<i class="fa fa-list"></i><span> Create Gallery</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?> -->
                    <?= GridView::widget([
                         'dataProvider' => $dataProvider,
                         'filterModel' => $searchModel,
                         'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],
                         'address:ntext',
                         'email:email',
                         'phone1',
                        ['class' => 'yii\grid\ActionColumn', 'template'=>'{update}'],
                      ],
                   ]); ?>
               </div>
            </div>
        </div>
    </div>
</div>
