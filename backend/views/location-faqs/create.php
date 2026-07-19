<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\LocationFaqs */

$this->title = 'Create Location FAQ';
$this->params['breadcrumbs'][] = ['label' => 'Location FAQs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-faqs-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'locations' => $locations,
    ]) ?>

</div>
