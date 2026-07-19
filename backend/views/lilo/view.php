<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Lilo */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Lilos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="lilo-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'main_title',
            'main_subtitle',
            'main_image',
            'main_image_alt',
            'title1',
            'subtitle1',
            'icon1',
            'icon1_alt',
            'title2',
            'subtitle2',
            'icon2',
            'icon2_alt',
            'title3',
            'subtitle3',
            'icon3',
            'icon3_alt',
            'CB',
            'UB',
            'DOC',
            'DOU',
        ],
    ]) ?>

</div>
