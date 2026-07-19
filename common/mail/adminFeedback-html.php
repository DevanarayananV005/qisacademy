<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $name  string user name*/
/* @var $email string user email */
/* @var $body  string the review */

?>
<div class="admin-feedback">
    <p><?= Html::encode($name) ?>(<?= Html::encode($email) ?>) wrote new review.</p>

    <blockquote>
        <?= Html::encode($comments) ?>
    </blockquote>
</div>