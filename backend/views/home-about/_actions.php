<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\HomeAbout */
/* @var $showView bool whether to show the View button */
$showView = isset($showView) ? $showView : true;
?>
<div class="home-about-actions" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
    <?php if ($showView) { ?>
        <?= Html::a('<i class="fa fa-eye"></i> View', ['view', 'id' => $model->id], ['class' => 'btn btn-info btn-sm', 'style' => 'margin:0;']) ?>
    <?php } ?>
    <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;']) ?>
    <?= Html::a(
        $model->status ? '<i class="fa fa-toggle-off"></i> Make Inactive' : '<i class="fa fa-toggle-on"></i> Make Active',
        ['toggle-status', 'id' => $model->id],
        [
            'class' => 'btn btn-warning btn-sm',
            'style' => 'margin:0;',
            'data' => [
                'confirm' => 'Change the status to ' . ($model->status ? 'Inactive' : 'Active') . '?',
                'method' => 'post',
            ],
        ]
    ) ?>
    <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-danger btn-sm',
        'style' => 'margin:0;',
        'data' => [
            'confirm' => 'Are you sure you want to delete the home about? You can add a new one afterwards.',
            'method' => 'post',
        ],
    ]) ?>
</div>
