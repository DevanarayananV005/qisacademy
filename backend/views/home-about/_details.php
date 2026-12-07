<?php

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\HomeAbout */
?>
<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'badge',
        'title',
        'title_highlight',
        [
            'attribute' => 'description',
            'format' => 'raw',
            'value' => HtmlPurifier::process($model->description),
        ],
        [
            'attribute' => 'bg_image',
            'format' => 'raw',
            'value' => $model->imageUrl()
                ? Html::img($model->imageUrl() . '?' . time(), ['width' => 200, 'style' => 'border:2px solid #d2d2d2;', 'alt' => 'Home about image'])
                : '(no image)',
        ],
        'button_text',
        'button_link',
        [
            'attribute' => 'status',
            'format' => 'raw',
            'value' => '<span class="label label-' . ($model->status ? 'success' : 'default') . '">' . Html::encode($model->getStatusLabel()) . '</span>',
        ],
        'DOC',
        'DOU',
    ],
]) ?>
