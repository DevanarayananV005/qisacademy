<?php

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

/* @var $this yii\web\View */
/* @var $model common\models\HeroSection|null the single hero section, or null when none exists yet */

$this->title = 'Hero Section';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="hero-section-index">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>
                </div>
                <div class="panel-body">
                    <?php if ($model === null) { ?>
                        <p>No hero section has been added yet.</p>
                        <?= Html::a('<i class="fa fa-plus"></i><span> Add Hero Section</span>', ['create'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                    <?php } else { ?>
                        <?= Html::a('<i class="fa fa-edit"></i><span> Update Hero Section</span>', ['update'], ['class' => 'btn btn-block btn-info btn-sm']) ?>
                        <br>
                        <table class="table table-bordered">
                            <tr>
                                <th style="width:220px"><?= Html::encode($model->getAttributeLabel('hero_pill')) ?></th>
                                <td><?= Html::encode($model->hero_pill) ?></td>
                            </tr>
                            <tr>
                                <th><?= Html::encode($model->getAttributeLabel('hero_header')) ?></th>
                                <td><?= HtmlPurifier::process($model->hero_header) ?></td>
                            </tr>
                            <tr>
                                <th><?= Html::encode($model->getAttributeLabel('hero_description')) ?></th>
                                <td><?= nl2br(Html::encode($model->hero_description)) ?></td>
                            </tr>
                            <tr>
                                <th><?= Html::encode($model->getAttributeLabel('hero_image')) ?></th>
                                <td>
                                    <?php if ($model->imageUrl()) { ?>
                                        <img width="200" style="border: 2px solid #d2d2d2;" src="<?= Html::encode($model->imageUrl() . '?' . time()) ?>" alt="Hero section image">
                                    <?php } ?>
                                </td>
                            </tr>
                        </table>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
