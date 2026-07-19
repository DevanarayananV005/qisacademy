<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\TitlesAndSubtitles */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Titles And Subtitles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="titles-and-subtitles-view">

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
            'brochure_download_title',
            'what_learn_title',
            'why_qis_title',
            'why_qis_subtitle',
            'studentsay_title',
            'studentsay_sub_title',
            'CB',
            'UB',
            'DOC',
            'DOU',
        ],
    ]) ?>

</div>
