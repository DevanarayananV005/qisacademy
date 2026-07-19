<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\LocationFaqs */

$this->title = 'Update Location FAQ: ' . $model->question;
$this->params['breadcrumbs'][] = ['label' => 'Location FAQs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-faqs-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'locations' => $locations,
    ]) ?>

</div>
