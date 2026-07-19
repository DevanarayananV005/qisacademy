<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model common\models\ContactEnquiry */

$this->title = 'Create Contact Enquiry';
$this->params['breadcrumbs'][] = ['label' => 'Contact Enquiries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="contact-enquiry-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
