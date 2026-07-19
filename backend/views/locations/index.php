<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\LocationsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Locations';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="locations-index">

    <div class="row">
        <div class="col-md-12">

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>

                <div class="panel-body">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => $searchModel,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'location',
                            [
    'attribute' => 'why_choose_image',
    'format' => 'raw',
    'value' => function ($data) {
        if (!empty($data->why_choose_image)) {
            // Match the same logic as banner images
            $imgUrl = Yii::$app->homeUrl . '../images/locations/location' . $data->id . '.' . $data->why_choose_image . '?' . rand();
            return '<img width="75" style="border: 2px solid #d2d2d2;" src="' . $imgUrl . '" />';
        }
        return '<span style="color:#999;">No image</span>';
    },
],


                            // 'overview',
                            // 'why_choose',
                            // 'curriculum_snapshot',
                            ['class' => 'yii\grid\ActionColumn', 'template' => '{update}'],
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>