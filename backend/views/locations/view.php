<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\Locations */

$this->title = $model->location;
$this->params['breadcrumbs'][] = ['label' => 'Locations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
            </div>

            <div class="panel-body">
                <?= Html::a('<i class="fa fa-list"></i><span> Manage Locations</span>', ['index'], ['class' => 'btn btn-warning']) ?>
                <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Are you sure you want to delete this item?',
                        'method' => 'post',
                    ],
                ]) ?>

                <?= DetailView::widget([
                    'model' => $model,
                    'attributes' => [
                        'id',
                        'location',
                        'overview:ntext',
                        'why_choose:ntext',
                        'why_choose_image',
                        'curriculum_snapshot:ntext',
                        'CB',
                        'UB',
                        'DOC',
                        'DOU',
                    ],
                ]) ?>
            </div>
        </div>
    </div>
</div>
