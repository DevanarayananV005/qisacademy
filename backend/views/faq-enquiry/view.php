<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use common\models\FaqEnquiry;

/* @var $this yii\web\View */
/* @var $model common\models\FaqEnquiry */

$this->title = 'Question from ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'FAQ Enquiries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>
            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Manage FAQ Enquiries</span>', ['index'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:20px;">
                    <?php if ($model->status != FaqEnquiry::STATUS_READ) { ?>
                        <?= Html::a('<i class="fa fa-check"></i> Mark Read', ['set-status', 'id' => $model->id, 'status' => FaqEnquiry::STATUS_READ], ['class' => 'btn btn-primary btn-sm', 'style' => 'margin:0;', 'data-method' => 'post']) ?>
                    <?php } ?>
                    <?php if ($model->status != FaqEnquiry::STATUS_RESOLVED) { ?>
                        <?= Html::a('<i class="fa fa-check-circle"></i> Mark Resolved', ['set-status', 'id' => $model->id, 'status' => FaqEnquiry::STATUS_RESOLVED], ['class' => 'btn btn-success btn-sm', 'style' => 'margin:0;', 'data-method' => 'post']) ?>
                    <?php } ?>
                    <?php if ($model->status != FaqEnquiry::STATUS_NEW) { ?>
                        <?= Html::a('<i class="fa fa-undo"></i> Mark New', ['set-status', 'id' => $model->id, 'status' => FaqEnquiry::STATUS_NEW], ['class' => 'btn btn-default btn-sm', 'style' => 'margin:0;', 'data-method' => 'post']) ?>
                    <?php } ?>
                    <?= Html::a('<i class="fa fa-trash"></i> Delete', ['delete', 'id' => $model->id], [
                        'class' => 'btn btn-danger btn-sm',
                        'style' => 'margin:0;',
                        'data' => ['confirm' => 'Delete this question?', 'method' => 'post'],
                    ]) ?>
                </div>
                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'id',
                        'name',
                        'email:email',
                        'phone',
                        'question:ntext',
                        ['attribute' => 'status', 'value' => $model->getStatusLabel()],
                        'ip_address',
                        'DOC',
                        'DOU',
                    ],
                ]) ?>
            </div>
        </div>
    </div>
</div>
