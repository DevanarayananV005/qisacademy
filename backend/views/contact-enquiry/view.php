<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\ContactEnquiry */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Contact Enquiries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="row">
    <div class="col-md-12">

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title"><?= Html::encode($this->title) ?></h3>


            </div>
            <div class="panel-body">

                <div class="panel-body"><div class="contact-enquiry-view">
                        <p>
                            <?=  Html::a('<i class="fa fa-list"></i><span> Manage Contact Enquiry</span>', ['index'], ['class' => 'btn btn-warning  btn-icon btn-icon-standalone']) ?>
                            <!--<?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>-->
                            <?= Html::a('Delete', ['delete', 'id' => $model->id], [
                            'class' => 'btn btn-danger',
                            'data' => [
                            'confirm' => 'Are you sure you want to delete this item?',
                            'method' => 'post',
                            ],
                            ]) ?>
                        </p>

                        <!-- <?= DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                                    'id',
            'name',
            'email:email',
            'phone',
            'subject',
            'enq_from',
            'location',
            'CB',
            'UB',
            'DOC',
            'DOU',
                        ],
                        ]) ?> -->
                        <table id="w0" class="table table-striped table-bordered detail-view"><tbody>
                                <tr><th>Name</th><td><?= $model->name ?></td></tr>   
                                  <?php
                                if (isset($model->phone) && $model->phone != '') {
                                    ?>
                                <tr><th>Phone</th><td><?= $model->phone ?></td></tr>
                                <?php } 
                                ?>
                                
                                <tr><th>Email</th><td><?= $model->email ?></td></tr>

                                <?php
                                if (isset($model->message) && $model->message != '') {
                                    ?>
                                    <tr><th>Comments</th><td><?= $model->message ?></td></tr>
                                    <?php
                                }
                                ?>
                              
                               
                            </tbody></table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


