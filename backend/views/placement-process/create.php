<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\PlacementProcess */

$this->title = 'Create Placement Process';
$this->params['breadcrumbs'][] = ['label' => 'Placement Processes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="placement-process-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
