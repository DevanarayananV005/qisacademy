<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\JobApplications */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Job Applications', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="job-applications-view">


    <p>
   <?=  Html::a('<i class="fa fa-list"></i><span> Manage Job Applications</span>', ['index'], ['class' => 'btn btn-warning  btn-icon btn-icon-standalone']) ?>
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
           
            'name',
            'email:email',
            'phone',
            [
                'attribute' => 'file',
                'format' => 'raw',
                'value' => function ($data) {
              if (!empty($data->file))
              $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $data->id);
                   $img = '<a href="' . Yii::$app->homeUrl . '../images/job-application/file' . $id . '.' . $data->file . '?' . rand() . '" " target="_blank" download/>Download Resume</a>';
                  return $img;
              },
               ],
        ],
    ]) ?> -->
    
     <body>
        <div style="border: 1px solid #9E9E9E;padding: 15px 0px;">
            <table border ="0"  class="main-tabl" style="width:100%">
                <thead>
                    <tr>
                        <th style="width:100%">
                            <div class="header" style="padding-bottom: 0px;">
                                <div class="main-header">
                                    <div class="main-header-left">
                                        <?php echo Html::img('https://' . Yii::$app->request->serverName . 'assets/images/logo.svg', $options = ['width' => '200px', 'style' => 'margin:0 auto;']) ?>
                                    </div>
                                </div>
                                <br/>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width:100%">
                            <div class="replay-content" style="text-align: justify;padding-right: 50px;padding-left: 50px;">
                                <div class="main-content">
                                    <table style="border-collapse: collapse;width: 100%;text-align: left;margin-bottom: 30px;border: 1px solid #c7c4c4;">
                                    <tr>
                                            <th style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">Job Title</th>
                                            <td style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">
                                           <?php 
                                           $job = \common\models\Careers::findOne($model->job_id);
                                           echo $job->job_title;?>
                                        </td>
                                        </tr>
                                        <tr>
                                            <th style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">Name</th>
                                            <td style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;"><?= $model->name ?></td>
                                        </tr>
                                        <tr>
                                            <th style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">Email</th>
                                            <td style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;"><?= $model->email ?></td>
                                        </tr>
                                        <tr>
                                            <th style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">Phone</th>
                                            <td style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;"><?= $model->phone ?></td>
                                        </tr>
                                         <tr>
                                            <th style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">Applied Date</th>
                                            <td style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;"><?= date("d/m/Y", strtotime($model->date)); ?></td>
                                        </tr>
                                      
                                      
                                         <tr>
                                            <th style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">Resume</th>
                                            <td style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;"><a href="<?= Yii::$app->homeUrl?>../images/job-applications/<?=$model->file ?>" download>Download</a></a></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </body>

</div>
