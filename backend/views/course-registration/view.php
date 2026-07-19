<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model common\models\CourseRegistration */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Course Registrations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="course-registration-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>

        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>





 <table border ="0"  class="main-tabl" style="width:100%">
                <thead>
                    <tr>
                        <th style="width:100%">
                            <div class="header" style="padding-bottom: 0px;">
                                <div class="main-header">
                                    <div class="main-header-left">
                                        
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
                                            <th style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">Course</th>
                                            <td style="border: 1px solid #c7c4c4;text-align: left;padding: 5px 10px;">
                                                <?php $val = \common\models\Cources::findOne($model->course_id);
                                                echo $val->title?>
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
                                        
                                     
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
</div>
