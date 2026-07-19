<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\Lilo */

$this->title = 'Create Lilo';
$this->params['breadcrumbs'][] = ['label' => 'Lilos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lilo-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
