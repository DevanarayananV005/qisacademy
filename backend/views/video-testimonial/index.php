<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\SliderSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Video Testimonial';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="slider-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                <?php // echo $this->render('_search', ['model' => $searchModel]); ?>
                <?=  Html::a('<i class="fa fa-list"></i><span> Create Video Testimonial</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                 <?= GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                 // 'filterModel' => $searchModel,
                    'columns' => [
                     ['class' => 'yii\grid\SerialColumn'],
                     
                     [
                      'attribute' => 'thumb_image',
                      'format' => 'raw',
                      'value' => function ($data) {
                    if (!empty($data->thumb_image))
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                         $img = '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/video-testimonial/thumb_image' . $id . '.' . $data->thumb_image . '?' . rand() . '" "/>';
                        return $img;
                    },
                     ],
                      'title',
                     [
                            'attribute' => 'sort_order',
                            'format' => 'raw',
                            'headerOptions' => ['style' => 'width:17%'],
                            'value' => function ($data) {                                    
                                return \yii\helpers\Html::textInput('sort_order', $data->sort_order, ['class' => 'form-control sort-order-update','id' => $data->id]);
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

<script>
$(document).ready(function() {
    $('.sort-order-update').change(function() {
        var val = $(this).val();
        var id = $(this).attr('id');
        $.ajax({
            url: '<?= Yii::$app->homeUrl ?>video-testimonial/order',
            type: 'post',
            data: {
                val: val,
                id: id
            },
            success: function(data) {

            }
        });
    });
});
</script>
