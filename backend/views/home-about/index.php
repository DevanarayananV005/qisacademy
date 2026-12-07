<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\HomeAbout|null the single record, or null when none exists yet */

$this->title = 'Home About';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="home-about-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <?php if ($model === null) { ?>
                        <p>No home about has been added yet.</p>
                        <?= Html::a('<i class="fa fa-plus"></i><span> Add Home About</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <?php } else { ?>
                        <?= $this->render('_actions', ['model' => $model]) ?>
                        <?= $this->render('_details', ['model' => $model]) ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
