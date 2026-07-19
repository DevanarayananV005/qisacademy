<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use dosamigos\ckeditor\CKEditor;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model common\models\Slider */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="slider-form form-inline">
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?php
            $data = \yii\helpers\ArrayHelper::map(\common\models\Cources::find()->where(['status' => 1])->all(), 'id', 'title');
            echo $form->field($model, 'course')->widget(Select2::classname(), [
                'data' => $data,
                'language' => 'en',
                'options' => ['placeholder' => 'Select Course'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]);
            ?>
    </div> 
    <!-- <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
            <?= $form->field($model, 'tools')->fileInput() ?>
            <?php
            if ($model->tools != '' && $model->id != "") {
                $tools = explode(',', $model->tools);
                if (!empty($tools)) {
                    $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $model->id);
                    echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/tools/tools' . $id . '.' . $model->tools . '?' . rand() . '" target="_blank" />';
                }
                ?>
                <br>
                <br>
            <?php }
            ?>
        </div> -->
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?php

if (!$model->isNewRecord) {
    if (isset($model->tools)) {
        $model->tools = explode(',', $model->tools);
    }
}

$tools = ArrayHelper::map(common\models\Tools::find()->where(['status' => 1])->all(), 'id', 'title');
echo $form->field($model, 'tools')->widget(Select2::classname(), [
    'data' => $tools,
    'language' => 'en',
    'options' => ['placeholder' => '-- Select Tools --'],
    'pluginOptions' => [
        'allowClear' => true,
        'multiple' => true
    ],
]);


      
            // if ($model->tools != '' && $model->id != "") {
        
            //     $tools = \common\models\Tools::findOne($model->tools);
            //     $tools = explode(',', $tools->tools);
            //     if (!empty($tools)) {
            //         $id = Yii::$app->EncryptDecrypt->encrypt('encrypt', $logo->id);
            //         echo '<img width="75" style="border: 2px solid #d2d2d2;margin-right:.5em;" src="' . Yii::$app->homeUrl . '../images/Tools/tools' . $id . '.' . $logo->tools . '?' . rand() . '" />';
            //     }
              ?>
       
    </div>
        <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'status')->dropDownList(['1' => 'Enabled', '0' => 'Disabled']) ?> 
    </div> 
    <div class='col-md-6 col-sm-6 col-xs-12 left_padd'>
    <?= $form->field($model, 'sort_order')->textInput() ?>
    </div>
        </div>


    <div class="row">
        <div class='col-md-12 col-sm-12 col-xs-12'>
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-block btn-success btn-sm', 'style' => 'float:right;']) ?>
            </div>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
