<?php

use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\grid\GridView;
use common\models\FaqEnquiry;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $status int|null */
/* @var $counts array */

$this->title = 'FAQ Enquiries';
$this->params['breadcrumbs'][] = $this->title;

$labelClass = [FaqEnquiry::STATUS_NEW => 'label-danger', FaqEnquiry::STATUS_READ => 'label-info', FaqEnquiry::STATUS_RESOLVED => 'label-success'];
?>
<div class="faq-enquiry-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <p class="text-muted">Questions sent through the "Frequently Asked Questions" form of the home page.</p>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px;">
                        <?= Html::a('All (' . array_sum($counts) . ')', ['index'], ['class' => 'btn btn-xs ' . ($status === null ? 'btn-primary' : 'btn-default'), 'style' => 'margin:0;']) ?>
                        <?php foreach (FaqEnquiry::statusLabels() as $value => $label) { ?>
                            <?= Html::a($label . ' (' . $counts[$value] . ')', ['index', 'status' => $value], ['class' => 'btn btn-xs ' . ($status === $value ? 'btn-primary' : 'btn-default'), 'style' => 'margin:0;']) ?>
                        <?php } ?>
                    </div>
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'rowOptions' => function ($data) {
                            return $data->status == FaqEnquiry::STATUS_NEW ? ['style' => 'font-weight:600;'] : [];
                        },
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            'name',
                            'email:email',
                            'phone',
                            [
                                'attribute' => 'question',
                                'value' => function ($data) {
                                    return StringHelper::truncate($data->question, 90);
                                },
                            ],
                            [
                                'attribute' => 'status',
                                'format' => 'raw',
                                'value' => function ($data) use ($labelClass) {
                                    return '<span class="label ' . $labelClass[$data->status] . '">' . Html::encode($data->getStatusLabel()) . '</span>';
                                },
                            ],
                            'DOC',
                            [
                                // The admin theme does not ship the glyphicon font, so the buttons use Font Awesome icons and text.
                                'class' => 'yii\grid\ActionColumn',
                                'header' => 'Actions',
                                'headerOptions' => ['style' => 'width:330px;'],
                                'contentOptions' => ['style' => 'white-space:nowrap;'],
                                'template' => '<div style="display:flex;flex-wrap:wrap;gap:6px;">{view}{read}{resolved}{delete}</div>',
                                'buttons' => [
                                    'view' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-eye"></i> View', $url, ['class' => 'btn btn-info btn-xs', 'style' => 'margin:0;', 'data-pjax' => '0']);
                                    },
                                    'read' => function ($url, $data) {
                                        if ($data->status != FaqEnquiry::STATUS_NEW) {
                                            return '';
                                        }
                                        return Html::a('<i class="fa fa-check"></i> Mark Read', ['set-status', 'id' => $data->id, 'status' => FaqEnquiry::STATUS_READ], ['class' => 'btn btn-primary btn-xs', 'style' => 'margin:0;', 'data-method' => 'post', 'data-pjax' => '0']);
                                    },
                                    'resolved' => function ($url, $data) {
                                        if ($data->status == FaqEnquiry::STATUS_RESOLVED) {
                                            return '';
                                        }
                                        return Html::a('<i class="fa fa-check-circle"></i> Mark Resolved', ['set-status', 'id' => $data->id, 'status' => FaqEnquiry::STATUS_RESOLVED], ['class' => 'btn btn-success btn-xs', 'style' => 'margin:0;', 'data-method' => 'post', 'data-pjax' => '0']);
                                    },
                                    'delete' => function ($url, $data) {
                                        return Html::a('<i class="fa fa-trash"></i> Delete', $url, [
                                            'class' => 'btn btn-danger btn-xs',
                                            'style' => 'margin:0;',
                                            'data-confirm' => 'Delete this question?',
                                            'data-method' => 'post',
                                            'data-pjax' => '0',
                                        ]);
                                    },
                                ],
                            ],
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>
