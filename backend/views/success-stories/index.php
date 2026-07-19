<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\SuccessStoriesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Success Stories';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="success-stories-index">

<div class="row">
        <div class="col-md-12">

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>


                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                    
                    <!-- <?=  Html::a('<i class="fa fa-list"></i><span> Create Success Stories</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?> -->
                    <?= GridView::widget([
                         'dataProvider' => $dataProvider,
                         'filterModel' => $searchModel,
                         'columns' => [
                        ['class' => 'yii\grid\SerialColumn'],
                        'title',
                        [
                            'attribute' => 'thump_image',
                            'format' => 'raw',
                            'value' => function ($data) {
                                if (!empty($data->thump_image))
                                $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                                $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/success-stories/thump_image' . $id . '.' . $data->thump_image . '?' . rand() . '" />';
                                   
                                return $img;
                            },
                        ],
                        [
                            'attribute' => 'video',
                            'format' => 'raw',
                            'value' => function ($data) {
                                if (!empty($data->video))
                                $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                                $img = '<a href="' . Yii::$app->homeUrl . '../images/success-stories/video' . $id . '.' . $data->video . '?' . rand() . '" target="_blank"/>Click</a>';
                                   
                                return $img;
                            },
                        ],
           
 
            ['class' => 'yii\grid\ActionColumn', 'template'=>'{update}'],
        ],
        ]); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
