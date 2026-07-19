<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $faqs common\models\LocationFaqs[] */

$this->title = 'Location FAQs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="location-faqs-index">

    <p>
        <?= Html::a('Create FAQ', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Location</th>
                <th>Question</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($faqs as $index => $faq): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= Html::encode($faq->location->location) ?></td>
                    <td><?= Html::encode($faq->question) ?></td>
                    <td>
                        <?= Html::a('Update', ['update', 'id' => $faq->id], ['class' => 'btn btn-primary btn-sm']) ?>
                        <?= Html::a('Delete', ['delete', 'id' => $faq->id], [
                            'class' => 'btn btn-danger btn-sm',
                            'data' => ['confirm' => 'Are you sure?', 'method' => 'post']
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>
