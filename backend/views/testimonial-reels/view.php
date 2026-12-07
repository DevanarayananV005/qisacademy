<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\InstagramReels */

$this->title = $model->title ?: 'Reel #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Testimonial Reels', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Manage Testimonial Reels</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <?= Html::a('<i class="fa fa-edit"></i> Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;']) ?>
                    <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'style' => 'margin:0;',
                        'data' => ['confirm' => 'Are you sure you want to delete this reel?', 'method' => 'post'],
                    ]) ?>
                </div>
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'id',
                        'title',
                        [
                            'attribute' => 'reel_url',
                            'format' => 'raw',
                            'value' => Html::a(Html::encode($model->reel_url), $model->getPublicUrl(), ['target' => '_blank', 'rel' => 'noopener']),
                        ],
                        'sort_order',
                        ['attribute' => 'status', 'value' => $model->getStatusLabel()],
                        'DOC',
                        'DOU',
                    ],
                ]) ?>
                <h4>Preview</h4>
                <iframe src="<?= Html::encode($model->reel_url) ?>" width="326" height="560" frameborder="0" scrolling="no" allowtransparency="true" loading="lazy" title="Reel preview"></iframe>
            </div>
        </div>
    </div>
</div>
