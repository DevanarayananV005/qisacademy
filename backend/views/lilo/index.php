<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel common\models\LiloSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Lilos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lilo-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Lilo', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'main_title',
            'main_subtitle',
            'main_image',
            'main_image_alt',
            //'title1',
            //'subtitle1',
            //'icon1',
            //'icon1_alt',
            //'title2',
            //'subtitle2',
            //'icon2',
            //'icon2_alt',
            //'title3',
            //'subtitle3',
            //'icon3',
            //'icon3_alt',
            //'CB',
            //'UB',
            //'DOC',
            //'DOU',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
